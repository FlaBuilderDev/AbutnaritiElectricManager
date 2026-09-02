<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // Validamos TUS campos (SKU, Stock, Unit...)
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'type'        => ['required', 'in:material,servicio'],
            'sku'         => ['nullable', 'string', 'max:50', 'unique:products,sku'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'unit'        => ['nullable', 'string', 'max:20'], 
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'price.required' => 'Debes indicar un precio base.',
            'sku.unique' => 'Este código SKU ya está en uso.',
        ]);

        Product::create($data);

        // Usamos 'success' para que salga la alerta verde moderna
        return redirect()->route('products.index')
            ->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'type'        => ['required', 'in:material,servicio'],
            'sku'         => ['nullable', 'string', 'max:50', 'unique:products,sku,' . $product->id],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['nullable', 'integer', 'min:0'],
            'unit'        => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado.');
    }
}