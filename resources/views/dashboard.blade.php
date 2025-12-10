<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <div class="bg-[#1e293b] border border-gray-700 rounded-xl shadow-lg p-6 mb-6 flex justify-between items-center">
            <h2 class="font-bold text-3xl text-white tracking-wide">Inicio</h2>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-blue-900/30 text-blue-400 border border-blue-800">
                    v1.0
                </span>
                <h2 class="font-bold text-2xl text-gray-400">Panel de Control</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            
            <a href="{{ route('quotes.index') }}" class="block group h-full">
                <div class="bg-[#1e293b] border border-gray-700 rounded-xl p-5 relative h-32 flex flex-col justify-between transition-all duration-300 group-hover:border-blue-500 group-hover:shadow-lg group-hover:shadow-blue-500/20 group-hover:-translate-y-1 cursor-pointer">
                    <div class="text-gray-400 text-sm font-medium group-hover:text-blue-400 transition-colors">Presupuestos</div>
                    <div class="text-4xl font-bold text-white">{{ $stats['quotes_count'] }}</div>
                    <div class="absolute top-5 right-5 bg-blue-900/50 p-2 rounded-lg group-hover:bg-blue-600 transition-colors">
                        <svg class="w-5 h-5 text-blue-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('clients.index') }}" class="block group h-full">
                <div class="bg-[#1e293b] border border-gray-700 rounded-xl p-5 relative h-32 flex flex-col justify-between transition-all duration-300 group-hover:border-green-500 group-hover:shadow-lg group-hover:shadow-green-500/20 group-hover:-translate-y-1 cursor-pointer">
                    <div class="text-gray-400 text-sm font-medium group-hover:text-green-400 transition-colors">Clientes</div>
                    <div class="text-4xl font-bold text-white">{{ $stats['clients_count'] }}</div>
                    <div class="absolute top-5 right-5 bg-green-900/50 p-2 rounded-lg group-hover:bg-green-600 transition-colors">
                        <svg class="w-5 h-5 text-green-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('products.index') }}" class="block group h-full">
                <div class="bg-[#1e293b] border border-gray-700 rounded-xl p-5 relative h-32 flex flex-col justify-between transition-all duration-300 group-hover:border-yellow-500 group-hover:shadow-lg group-hover:shadow-yellow-500/20 group-hover:-translate-y-1 cursor-pointer">
                    <div class="text-gray-400 text-sm font-medium group-hover:text-yellow-400 transition-colors">Productos</div>
                    <div class="text-4xl font-bold text-white">{{ $stats['products_count'] }}</div>
                    <div class="absolute top-5 right-5 bg-yellow-900/50 p-2 rounded-lg group-hover:bg-yellow-600 transition-colors">
                        <svg class="w-5 h-5 text-yellow-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('users.index') }}" class="block group h-full">
                <div class="bg-[#1e293b] border border-gray-700 rounded-xl p-5 relative h-32 flex flex-col justify-between transition-all duration-300 group-hover:border-purple-500 group-hover:shadow-lg group-hover:shadow-purple-500/20 group-hover:-translate-y-1 cursor-pointer">
                    <div class="text-gray-400 text-sm font-medium group-hover:text-purple-400 transition-colors">Usuarios</div>
                    <div class="text-4xl font-bold text-white">{{ $stats['users_count'] }}</div>
                    <div class="absolute top-5 right-5 bg-purple-900/50 p-2 rounded-lg group-hover:bg-purple-600 transition-colors">
                        <svg class="w-5 h-5 text-purple-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </a>

            <a href="{{ route('quotes.index', ['status' => 'sent']) }}" class="block group h-full">
                <div class="bg-[#1e293b] border border-gray-700 rounded-xl p-5 relative h-32 flex flex-col justify-between transition-all duration-300 group-hover:border-yellow-600 group-hover:shadow-lg group-hover:-translate-y-1 cursor-pointer">
                    <div class="text-gray-400 text-sm font-medium group-hover:text-yellow-500 transition-colors">Pendientes</div>
                    <div class="text-4xl font-bold text-yellow-500">{{ $stats['pending_quotes'] }}</div>
                </div>
            </a>

            <div class="bg-[#1e293b] border border-gray-700 rounded-xl p-5 relative h-32 flex flex-col justify-between">
                <div class="text-gray-400 text-sm font-medium">Ingresos</div>
                <div class="text-3xl font-bold text-green-500">{{ number_format($stats['income_total'], 2) }}€</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-[#1e293b] rounded-xl border border-gray-700 p-6 h-full">
                <h3 class="text-white font-bold mb-4">Últimos presupuestos</h3>
                <div class="space-y-4">
                    @foreach($lastQuotes as $quote)
                    <div class="flex justify-between items-center border-b border-gray-700 pb-2 last:border-0 last:pb-0">
                        <div>
                            <div class="text-gray-200 text-sm font-medium">#{{ $quote->number ?? $quote->id }} · {{ $quote->client->name ?? 'Cliente' }}</div>
                            <div class="text-gray-500 text-xs">{{ $quote->created_at->format('d/m/Y') }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-white font-bold text-sm">{{ number_format($quote->total, 2) }}€</div>
                            <span class="text-[10px] px-2 py-0.5 rounded 
                                {{ $quote->status == 'accepted' ? 'bg-green-900 text-green-300' : 
                                  ($quote->status == 'rejected' ? 'bg-red-900 text-red-300' : 'bg-blue-900 text-blue-300') }}">
                                {{ ucfirst($quote->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 p-6 h-full">
                <h3 class="text-white font-bold mb-4">Últimos clientes</h3>
                <div class="space-y-4">
                    @foreach($lastClients as $client)
                    <div class="border-b border-gray-700 pb-2 last:border-0 last:pb-0">
                        <div class="text-gray-200 text-sm font-medium">{{ $client->name }}</div>
                        <div class="text-gray-500 text-xs">{{ $client->email }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-[#1e293b] rounded-xl border border-gray-700 p-6 h-full">
                <h3 class="text-white font-bold mb-4">Últimos productos</h3>
                <div class="space-y-4">
                    @foreach($lastProducts as $product)
                    <div class="flex justify-between items-center border-b border-gray-700 pb-2 last:border-0 last:pb-0">
                        <div class="text-gray-200 text-sm">{{ $product->name }}</div>
                        <div class="text-gray-400 text-sm font-bold">{{ number_format($product->price, 2) }}€</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-[#1e293b] rounded-xl border border-gray-700 p-6">
                <h3 class="text-white font-bold mb-6 text-center">Estado de Presupuestos</h3>
                <div class="relative h-64">
                    <canvas id="quotesChart"></canvas>
                </div>
            </div>
            <div class="bg-[#1e293b] rounded-xl border border-gray-700 p-6">
                <h3 class="text-white font-bold mb-6 text-center">Volumen de Datos</h3>
                <div class="relative h-64">
                    <canvas id="clientsProductsChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        Chart.defaults.color = '#9ca3af';
        Chart.defaults.borderColor = '#334155';

        const quotesCtx = document.getElementById('quotesChart').getContext('2d');
        new Chart(quotesCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pendientes', 'Aceptados', 'Rechazados', 'Borrador'],
                datasets: [{
                    data: [
                        {{ \App\Models\Quote::where('status','sent')->count() }},
                        {{ \App\Models\Quote::where('status','accepted')->count() }},
                        {{ \App\Models\Quote::where('status','rejected')->count() }},
                        {{ \App\Models\Quote::where('status','draft')->count() }}
                    ],
                    backgroundColor: ['#eab308', '#22c55e', '#ef4444', '#3b82f6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 20 } } }
            }
        });

        const cpCtx = document.getElementById('clientsProductsChart').getContext('2d');
        new Chart(cpCtx, {
            type: 'bar',
            data: {
                labels: ['Clientes', 'Productos', 'Usuarios'],
                datasets: [{
                    label: 'Cantidad',
                    data: [
                        {{ $stats['clients_count'] }}, 
                        {{ $stats['products_count'] }},
                        {{ $stats['users_count'] }}
                    ],
                    backgroundColor: ['#6366f1', '#eab308', '#a855f7'],
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { 
                    y: { beginAtZero: true, grid: { color: '#334155' } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    </script>
</x-app-layout>