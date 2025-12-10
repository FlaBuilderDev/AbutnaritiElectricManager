@extends('layout')

@section('title', 'Editar cliente')

@section('content')
<div class="container mx-auto p-6">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-semibold text-slate-100">Editar cliente</h2>
        <a href="{{ route('clients.index') }}" class="text-slate-300 hover:text-white text-sm">Volver</a>
    </div>

    <div class="rounded-lg border border-slate-700 bg-slate-800/50 p-6">
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @method('PUT')
            @include('clients._form', ['client' => $client])
        </form>
    </div>
</div>
@endsection