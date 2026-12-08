# SalesPulse BI — System Analityki Sprzedaży, Marży i Produktów (ETL + SQL KPI)

Aplikacja webowa klasy Business Intelligence zbudowana w **Laravel 13**, umożliwiająca import transakcji sprzedażowych z plików CSV, normalizację katalogu produktów oraz analizę kluczowych wskaźników KPI w czasie rzeczywistym.

## Główne funkcjonalności
- **Autoryzacja i izolacja danych użytkowników (`Laravel Breeze`):** Każdy analityk pracuje na własnym, odizolowanym zestawie danych (ochrona przed dostępem do cudzych paczek importu — HTTP `403 Forbidden`).
- **Silnik ETL importu plików CSV (`CsvImportService`):** Walidacja formatu i rozmiaru pliku przez `ImportCsvRequest`, normalizacja słownika produktów (`Product::firstOrCreate`) oraz atomowy zapis w transakcji bazodanowej `DB::transaction`.
- **Analityka SQL i wskaźniki ekonometryczne (`SalesAnalyticsService`):** Agregacje po stronie bazy danych (`SUM`, `GROUP BY`, `JOIN`, `COALESCE`) wyliczające łączny przychód, zysk brutto, marżę procentową, średni koszyk (AOV), strukturę regionów oraz ranking Top 5 produktów (Pareto).
- **Interaktywna wizualizacja danych:** Wykres słupkowy sprzedaży i zysku według regionów (`Chart.js`) z dynamicznym filtrowaniem po regionie i zakresie dat.
- **Testy automatyczne QA (`PHPUnit`):** Pokrycie kluczowych ścieżek testami integracyjnymi (`SalesDashboardTest`: import CSV, walidacja negatywna, izolacja bezpieczeństwa `403`).

## Stack technologiczny
- **Backend:** PHP 8.3, Laravel 13, Eloquent ORM, SQLite / MySQL
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js
- **Testy:** PHPUnit (Feature & Unit Tests)
