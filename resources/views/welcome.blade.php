<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SalesPulse BI — System Analityki Sprzedaży i Marży</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col justify-between">
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <span class="font-bold text-xl text-gray-900">SalesPulse <span class="text-indigo-600">BI</span></span>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-900">
                        Przejdź do Dashboardu
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                        Zaloguj się
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-900">
                        Załóż konto
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-16 text-center space-y-6">
        <span class="inline-block px-3 py-1 text-xs font-semibold bg-gray-200 text-gray-800 rounded-full">
            Laravel 13 • SQL Analytics • ETL CSV • PHPUnit QA
        </span>
        <h1 class="text-3xl sm:text-5xl font-bold text-gray-900 tracking-tight">
            Analityka sprzedaży, marży i produktów w jednym miejscu
        </h1>
        <p class="text-base sm:text-lg text-gray-600 max-w-2xl mx-auto">
            Wgraj plik CSV z transakcjami, a silnik ETL zweryfikuje dane, znormalizuje katalog produktów i wyliczy kluczowe wskaźniki KPI (przychód, zysk brutto, marżę %, średni koszyk oraz analizę Pareto).
        </p>

        <div class="pt-4 flex flex-wrap justify-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-3 bg-gray-800 text-white font-medium rounded-lg hover:bg-gray-900">
                    Otwórz swój panel analityczny →
                </a>
            @else
                <a href="{{ route('register') }}" class="px-6 py-3 bg-gray-800 text-white font-medium rounded-lg hover:bg-gray-900">
                    Rozpocznij za darmo (Rejestracja)
                </a>
                <a href="{{ route('login') }}" class="px-6 py-3 bg-white border border-gray-300 text-gray-800 font-medium rounded-lg hover:bg-gray-100">
                    Mam już konto (Logowanie)
                </a>
            @endauth
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-12 text-left">
            <div class="bg-white p-5 rounded-lg border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-1">1. Import ETL z CSV</h3>
                <p class="text-sm text-gray-600">Walidacja plików przez FormRequest oraz bezpieczny zapis w transakcjach bazodanowych.</p>
            </div>
            <div class="bg-white p-5 rounded-lg border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-1">2. Agregacje SQL i KPI</h3>
                <p class="text-sm text-gray-600">Automatyczne wyliczanie zysku, marży procentowej, sprzedaży wg regionów i Top 5 Pareto.</p>
            </div>
            <div class="bg-white p-5 rounded-lg border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-1">3. Testy automatyczne QA</h3>
                <p class="text-sm text-gray-600">Pokrycie kluczowych ścieżek testami integracyjnymi PHPUnit (funkcjonalne, negatywne i 403).</p>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
        SalesPulse BI • Projekt portfolio PHP / Laravel & Data Analytics — Mateusz Sęk
    </footer>
</body>
</html>
