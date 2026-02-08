<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Quote;
use App\Models\Work;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index()
    {
        $works = Work::with('client', 'quote')
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('works.index', compact('works'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        // Cargamos presupuestos aceptados preferiblemente
        $quotes  = Quote::with('client')->orderBy('id', 'desc')->get(); 
        $work = new Work();

        return view('works.create', compact('clients', 'quotes', 'work'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'    => ['required', 'exists:clients,id'],
            'quote_id'     => ['nullable', 'exists:quotes,id'],
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'start_date'   => ['required', 'date'],
            'end_date'     => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'       => ['required', 'in:pending,in_progress,done,cancelled'],
            'hours'        => ['nullable', 'numeric', 'min:0'],
            'total'        => ['nullable', 'numeric', 'min:0'],
            'notes'        => ['nullable', 'string'],
        ]);

        $data['hours'] = $data['hours'] ?? 0;

        // Generar número de orden (OT)
        $lastOrderId = Work::max('order_id');
        $data['order_id'] = $lastOrderId ? $lastOrderId + 1 : 1;

        // Calcular total si no viene (Precio hora 25€ por defecto)
        $precioHora = 25;
        $data['total'] = $data['total'] ?? ($data['hours'] * $precioHora);

        Work::create($data);

        // CAMBIO AQUÍ: Usamos 'success' para la alerta verde moderna
        return redirect()->route('works.index')->with('success', 'Trabajo creado correctamente.');
    }

    public function show(Work $work)
    {
        // Si no tienes vista show, podemos reutilizar edit o redirigir
        return redirect()->route('works.edit', $work);
    }

    public function edit(Work $work)
    {
        $clients = Client::orderBy('name')->get();
        $quotes  = Quote::orderBy('id', 'desc')->get();

        return view('works.edit', compact('work', 'clients', 'quotes'));
    }

    public function update(Request $request, Work $work)
    {
        $data = $request->validate([
            'client_id'    => ['required', 'exists:clients,id'],
            'quote_id'     => ['nullable', 'exists:quotes,id'],
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'start_date'   => ['required', 'date'],
            'end_date'     => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'       => ['required', 'in:pending,in_progress,done,cancelled'],
            'hours'        => ['nullable', 'numeric', 'min:0'],
            'total'        => ['nullable', 'numeric', 'min:0'],
            'notes'        => ['nullable', 'string'],
        ]);

        // Recalcular total si cambian las horas y no fijan un total manual
        if($request->filled('hours') && !$request->filled('total')) {
             $data['total'] = $request->hours * 25; // 25€/h (se puede cambiar)
        }

        $work->update($data);

        return redirect()->route('works.index')->with('success', 'Trabajo actualizado correctamente.');
    }

    public function destroy(Work $work)
    {
        $work->delete();
        return redirect()->route('works.index')->with('success', 'Trabajo eliminado.');
    }
}