<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                SalesPulse BI — Analityka Sprzedaży i Marży
            </h2>
            <span class="text-sm text-gray-500">Panel analityczny (ETL + SQL KPI)</span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Komunikaty sukcesu i błędów walidacji --}}
            @if (session('status'))
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Sekcja 1: Import CSV + Filtry --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">1. Import danych sprzedażowych (CSV)</h3>
                    <p class="text-xs text-gray-500 mb-4">
                        Kolumny: <code>product_name,category,sku,region,quantity,revenue,cost,sale_date</code>
                    </p>
                    <form action="{{ route('dashboard.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3">
                        @csrf
                        <input type="file" name="csv_file" accept=".csv,.txt" required
                               class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md p-2">
                        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-900 whitespace-nowrap">
                            Importuj CSV
                        </button>

                    </form>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">2. Filtrowanie KPI</h3>
                    <form action="{{ route('dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Region</label>
                            <select name="region" class="w-full text-sm border-gray-300 rounded-md">
                                <option value="">Wszystkie</option>
                                @foreach ($regions as $reg)
                                    <option value="{{ $reg }}" @selected($region === $reg)>{{ $reg }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Od daty</label>
                            <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full text-sm border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Do daty</label>
                            <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full text-sm border-gray-300 rounded-md">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="px-3 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-900">
                                Filtruj
                            </button>
                            <a href="{{ route('dashboard') }}" class="px-3 py-2 bg-gray-100 text-gray-700 text-sm rounded-md hover:bg-gray-200">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sekcja 2: 4 Kafelki KPI --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-sm text-gray-500">Łączny przychód</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($kpi['revenue'], 2, ',', ' ') }} zł</div>
                    <div class="text-xs text-gray-400 mt-1">Transakcji: {{ $kpi['transactions'] }} ({{ $kpi['quantity'] }} szt.)</div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-sm text-gray-500">Zysk brutto</div>
                    <div class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($kpi['profit'], 2, ',', ' ') }} zł</div>
                    <div class="text-xs text-gray-400 mt-1">Koszt własny: {{ number_format($kpi['cost'], 2, ',', ' ') }} zł</div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-sm text-gray-500">Marża procentowa</div>
                    <div class="text-2xl font-bold text-indigo-600 mt-1">{{ number_format($kpi['margin_percent'], 2, ',', ' ') }}%</div>
                    <div class="text-xs text-gray-400 mt-1">Rentowność sprzedaży</div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <div class="text-sm text-gray-500">Średni koszyk (AOV)</div>
                    <div class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($kpi['avg_order_value'], 2, ',', ' ') }} zł</div>
                    <div class="text-xs text-gray-400 mt-1">Średni przychód na transakcję</div>
                </div>
            </div>

            {{-- Sekcja 3: Wykres regionów + Top produkty Pareto --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Przychód i zysk wg regionów</h3>
                    @if ($salesByRegion->isEmpty())
                        <p class="text-sm text-gray-500">Brak danych. Wgraj pierwszy plik CSV powyżej, aby wygenerować wykres.</p>
                    @else
                        <canvas id="regionChart" height="160"></canvas>
                    @endif
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Top 5 produktów (Analiza Pareto)</h3>
                    @if ($topProducts->isEmpty())
                        <p class="text-sm text-gray-500">Brak danych produktowych.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b text-left text-gray-500">
                                        <th class="py-2">Produkt</th>
                                        <th class="py-2">Kategoria</th>
                                        <th class="py-2 text-right">Szt.</th>
                                        <th class="py-2 text-right">Przychód</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    @foreach ($topProducts as $prod)
                                        <tr>
                                            <td class="py-2 font-medium text-gray-800">{{ $prod->name }}</td>
                                            <td class="py-2 text-gray-500">{{ $prod->category }}</td>
                                            <td class="py-2 text-right">{{ $prod->total_quantity }}</td>
                                            <td class="py-2 text-right font-semibold">{{ number_format($prod->total_revenue, 2, ',', ' ') }} zł</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Sekcja 4: Historia paczek importu CSV --}}
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Historia importów CSV</h3>
                @if ($batches->isEmpty())
                    <p class="text-sm text-gray-500">Nie zaimportowano jeszcze żadnego pliku.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b text-left text-gray-500">
                                    <th class="py-2">Plik</th>
                                    <th class="py-2">Liczba wierszy</th>
                                    <th class="py-2">Data importu</th>
                                    <th class="py-2 text-right">Akcja</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach ($batches as $batch)
                                    <tr>
                                        <td class="py-2 font-medium text-gray-800">{{ $batch->filename }}</td>
                                        <td class="py-2">{{ $batch->rows_count }}</td>
                                        <td class="py-2 text-gray-500">{{ $batch->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="py-2 text-right">
                                            <form action="{{ route('dashboard.batches.destroy', $batch) }}" method="POST" onsubmit="return confirm('Usunąć ten import i powiązane transakcje?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline text-xs font-medium">
                                                    Usuń
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>

        @if ($salesByRegion->isNotEmpty())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctx = document.getElementById('regionChart');
                if (ctx && window.Chart) {
                    new window.Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: @json($salesByRegion->pluck('region')),
                            datasets: [
                                {
                                    label: 'Przychód (zł)',
                                    data: @json($salesByRegion->pluck('total_revenue')),
                                    backgroundColor: 'rgba(79, 70, 229, 0.8)',
                                    borderRadius: 6
                                },
                                {
                                    label: 'Zysk (zł)',
                                    data: @json($salesByRegion->pluck('total_profit')),
                                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                                    borderRadius: 6
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                }
            });
        </script>
    @endif
</x-app-layout>
