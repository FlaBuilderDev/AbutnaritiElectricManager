<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /** Lista de Usuarios */
    public function index()
    {
        // Ordenamos por nombre
        $users = User::orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    /** Formulario Crear */
    public function create()
    {
        return view('users.create');
    }

    /** Guardar Usuario Nuevo */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    /** Formulario Editar */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /** Actualizar Usuario */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
        ];

        // Solo validamos password si ha escrito una nueva
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Rules\Password::defaults()];
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Si escribió password, la encriptamos y la guardamos
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /** Borrar Usuario */
    public function destroy(User $user)
    {
        // Seguridad: No dejar que te borres a ti mismo
        if (auth()->id() == $user->id) {
            return back()->withErrors(['error' => 'No puedes borrar tu propio usuario.']);
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado.');
    }
}