<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        // Ordenamos por el más nuevo primero y paginamos de 10 en 10
        $clients = Client::orderBy('created_at', 'desc')->paginate(10);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $client = new Client();
        return view('clients.create', compact('client'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['nullable', 'email', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            // Validación unique
            'tax_id'  => ['nullable', 'string', 'max:50', 'unique:clients,tax_id'],
            'notes'   => ['nullable', 'string', 'max:1000'],
        ], [
            // AQUI ESTÁ LA TRADUCCIÓN (Segundo array)
            'tax_id.unique' => '⛔ Este NIF/CIF ya está registrado en la base de datos.',
            'name.required' => 'El nombre es obligatorio.',
        ]);

        // Crear un nuevo cliente con los datos validados
        Client::create($data);

        // Redirigir con mensaje de éxito al listado de clientes
        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['nullable', 'email', 'max:150'],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            // Validación unique ignorando al usuario actual
            'tax_id'  => ['nullable', 'string', 'max:50', 'unique:clients,tax_id,' . $client->id],
            'notes'   => ['nullable', 'string', 'max:1000'],
        ], [
            // AQUI ESTÁ LA TRADUCCIÓN
            'tax_id.unique' => '⛔ Este NIF/CIF ya pertenece a otro cliente.',
            'name.required' => 'El nombre es obligatorio.',
        ]);

        // Actualizar el cliente con los datos validados
        $client->update($data);

        // Redirigir con mensaje de éxito al listado de clientes
        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}