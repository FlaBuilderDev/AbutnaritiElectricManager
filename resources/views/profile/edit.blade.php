@extends('layout')

@section('title', 'Perfil de usuario')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        <h1 class="text-2xl font-semibold text-slate-100 mb-2">
            Perfil de usuario
        </h1>
        <p class="text-sm text-slate-400 mb-6">
            Gestiona los datos de tu cuenta, tu contraseña y la eliminación de tu usuario.
        </p>

        {{-- Información de perfil --}}
        <div class="rounded-xl border border-slate-700 bg-slate-900/70 p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- Cambio de contraseña --}}
        <div class="rounded-xl border border-slate-700 bg-slate-900/70 p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- Eliminar cuenta --}}
        <div class="rounded-xl border border-slate-800 bg-red-900/20 p-6">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection