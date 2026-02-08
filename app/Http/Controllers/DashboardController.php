<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas principales para las tarjetas
        $stats = [
            'quotes_count'         => Quote::count(),
            'clients_count'        => Client::count(),
            'products_count'       => Product::count(),
            'users_count'          => User::count(),
            // Consideramos "pendientes" los enviados (sent)
            'pending_quotes' => Quote::where('status', 'sent')->count(),
            // Total de presupuestos enviados o aceptados
            'income_total'   => Quote::whereIn('status', ['sent', 'accepted'])->sum('total'),
        ];

        // Últimos presupuestos (con cliente)
        $lastQuotes = Quote::with('client')
            ->latest()
            ->take(5)
            ->get();

        // Últimos clientes
        $lastClients = Client::latest()
            ->take(5)
            ->get();

        // Últimos productos
        $lastProducts = Product::latest()
            ->take(5)
            ->get();

        // Datos para el gráfico de estados de presupuestos
        $chartData = [
            'sent'     => Quote::where('status', 'sent')->count(),
            'accepted' => Quote::where('status', 'accepted')->count(),
            'rejected' => Quote::where('status', 'rejected')->count(),
            'draft'    => Quote::where('status', 'draft')->count(),
        ];

        // Retornar la vista del dashboard con los datos recopilados
        return view('dashboard', compact(
            'stats',
            'lastQuotes',
            'lastClients',
            'lastProducts',
            'chartData'
        ));
    }
}