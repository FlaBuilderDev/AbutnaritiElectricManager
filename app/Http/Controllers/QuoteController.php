<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use App\Models\Client;
use App\Models\Product; // Asegúrate de importar el modelo Product
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class QuoteController extends Controller
{
    /** Listado (Con filtro de estado para el Dashboard) */
    public function index(Request $request)
    {
        // Cargamos presupuestos con sus clientes, ordenados por fecha
        $query = Quote::with('client')->latest();

        // Si venimos del Dashboard pulsando "Pendientes", filtramos aquí
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $quotes = $query->paginate(10);

        return view('quotes.index', compact('quotes'));
    }

    /** Formulario de creación */
    public function create()
    {
        // Cargamos clientes para el select
        $clients = Client::orderBy('name')->get();
        return view('quotes.create', compact('clients'));
    }

    /** Guardar en Base de Datos */
    public function store(Request $request)
    {
        // Validamos los datos del formulario "Midnight"
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'date'      => ['required', 'date'],
            'status'    => ['required', 'in:draft,sent,accepted,rejected'],
            'notes'     => ['nullable', 'string', 'max:1000'],
        ]);

        // Lógica PRO: Generar número automático (0001, 0002...)
        $lastNumber = Quote::max('number'); 
        $nextNumeric = $lastNumber ? ((int) $lastNumber + 1) : 1;
        $nextNumber = str_pad($nextNumeric, 4, '0', STR_PAD_LEFT);

        // Crear el presupuesto
        $quote = Quote::create([
            'client_id' => $data['client_id'],
            'number'    => $nextNumber, // Guardamos el número generado
            'date'      => $data['date'],
            'status'    => $data['status'],
            'notes'     => $data['notes'] ?? null,
            'total'     => 0, // Empieza en 0 hasta que metamos productos
        ]);

        // Redirigir a la lista con mensaje 'success' (para que salga la alerta verde)
        return redirect()
            ->route('quotes.index')
            ->with('success', 'Presupuesto #' . $nextNumber . ' creado correctamente.');
    }

    /** Formulario de edición (Para añadir productos luego) */
    public function edit(Quote $quote)
    {
        $clients = Client::orderBy('name')->get();
        // CARGAMOS LOS PRODUCTOS
        $products = Product::orderBy('name')->get(); 
        
        return view('quotes.edit', compact('quote', 'clients', 'products'));
    }

    /** Actualizar datos básicos */
    public function update(Request $request, Quote $quote)
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'date'      => ['required', 'date'],
            'status'    => ['required', 'in:draft,sent,accepted,rejected'],
            'notes'     => ['nullable', 'string', 'max:1000'],
        ]);

        $quote->update($data);

        return redirect()
            ->route('quotes.index')
            ->with('success', 'Presupuesto actualizado correctamente.');
    }

    /** Eliminar */
    public function destroy(Quote $quote)
    {
        $quote->delete();

        return redirect()
            ->route('quotes.index')
            ->with('success', 'Presupuesto eliminado.');
    }

    /** Generar PDF (Tu código original adaptado) */
    public function pdf(Quote $quote)
    {
        $quote->load(['client', 'items.product']);

        // Ruta del logo
        $logoPath = public_path('logo_abutnariti.png'); 

        $pdf = Pdf::loadView('quotes.pdf', [
            'quote'    => $quote,
            'logoPath' => file_exists($logoPath) ? $logoPath : null, // 
        ])->setPaper('a4', 'portrait');

        return $pdf->download('presupuesto-' . ($quote->number ?? $quote->id) . '.pdf');
    }

    // ==========================================
    //  FUNCIONES PARA LAS LÍNEAS (ITEMS)
    // ==========================================

    /** Añadir línea (Inteligente: Catálogo o Manual) */
    public function addLine(Request $request, Quote $quote)
    {
        // 1. Validamos: O nos mandan un producto_id O nos mandan una descripción manual
        $data = $request->validate([
            'product_id'  => 'nullable|exists:products,id', // Opción A: Producto del catálogo
            'description' => 'nullable|string|max:255',     // Opción B: Manual
            'quantity'    => 'required|numeric|min:0.01',
            'price'       => 'nullable|numeric|min:0',      // Opcional si viene de producto
        ]);

        // 2. Lógica para decidir qué datos guardar
        if (!empty($data['product_id'])) {
            // -- ES UN PRODUCTO DEL CATÁLOGO --
            $product = \App\Models\Product::find($data['product_id']);
            
            $description = $product->name; // Usamos el nombre del producto
            $price = $product->price;      // Usamos el precio del producto
            $productId = $product->id;     // Guardamos la referencia ID
            
        } else {
            // -- ES UNA LÍNEA MANUAL --
            // Aquí descripción y precio son obligatorios si no hay producto
            if(empty($data['description']) || !isset($data['price'])) {
                return back()->withErrors(['description' => 'Debes poner una descripción y precio o elegir un producto.']);
            }
            $description = $data['description'];
            $price = $data['price'];
            $productId = null;
        }

        // 3. Crear la línea
        $lineTotal = $data['quantity'] * $price;

        $quote->items()->create([
            'product_id'  => $productId, // Guardamos el ID si existe
            'description' => $description,
            'quantity'    => $data['quantity'],
            'price'       => $price,
            'total'       => $lineTotal,
        ]);

        $this->recalculateTotal($quote);

        return back()->with('success', 'Línea añadida correctamente.');
    }

    /** Actualizar una línea existente (Edición rápida) */
    public function updateLine(Request $request, \App\Models\QuoteItem $item)
    {
        // 1. Validar
        $data = $request->validate([
            'description' => 'required|string|max:255',
            'quantity'    => 'required|numeric|min:0.01',
            'price'       => 'required|numeric|min:0',
        ]);

        // 2. Calcular nuevo total de la línea
        $lineTotal = $data['quantity'] * $data['price'];

        // 3. Actualizar la línea
        $item->update([
            'description' => $data['description'],
            'quantity'    => $data['quantity'],
            'price'       => $data['price'],
            'total'       => $lineTotal,
        ]);

        // 4. Recalcular el total global del presupuesto
        $this->recalculateTotal($item->quote);

        return back()->with('success', 'Línea actualizada.');
    }

    /** Eliminar línea */
    public function deleteLine($itemId)
    {
        // Buscamos la línea
        $item = \App\Models\QuoteItem::findOrFail($itemId);
        $quote = $item->quote; // Guardamos referencia al padre

        // La borramos
        $item->delete();

        // Recalculamos el total
        $this->recalculateTotal($quote);

        return back()->with('success', 'Línea eliminada.');
    }

    /** Función privada para sumar todo */
    private function recalculateTotal(Quote $quote)
    {
        // Sumamos la columna 'total' de todas las líneas
        $grandTotal = $quote->items()->sum('total');
        
        // Actualizamos el presupuesto
        $quote->update(['total' => $grandTotal]);
    }
}