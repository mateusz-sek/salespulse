# SalesPulse BI — System Analityki Sprzedaży, Marży i Produktów (ETL + SQL KPI)

🌐 **Live Demo (Aplikacja online):** [https://onrender.com](https://onrender.com)  
📄 **Przykładowy plik do testów importu:** [`sample_sales.csv`](./sample_sales.csv)

Aplikacja webowa klasy Business Intelligence zbudowana w **Laravel 13**, umożliwiająca import transakcji sprzedażowych z plików CSV, normalizację katalogu produktów oraz analizę kluczowych wskaźników KPI w czasie rzeczywistym.

---

## Główne funkcjonalności

- **Autoryzacja i izolacja danych użytkowników (`Laravel Breeze`):** Każdy analityk pracuje na własnym, odizolowanym zestawie danych (ochrona przed dostępem do cudzych paczek importu — HTTP `403 Forbidden`).
- **Silnik ETL importu plików CSV (`CsvImportService`):**
  - Walidacja formatu (`.csv`, `.txt`) i rozmiaru pliku (`max 5 MB`) przez klasę `ImportCsvRequest`.
  - Normalizacja słownika produktów (`Product::firstOrCreate`) zapobiegająca duplikatom w bazie relacyjnej.
  - Atomowy zapis transakcji w `DB::transaction` (gwarancja spójności danych — pełny rollback w razie błędu).
- **Analityka SQL i wskaźniki ekonometryczne (`SalesAnalyticsService`):**
  - Agregacje wykonywane po stronie silnika SQL (`SUM`, `GROUP BY`, `JOIN`, `COALESCE`).
  - Dynamiczne wyliczanie przychodu, zysku brutto, marży procentowej, średniej wartości koszyka (AOV), struktury regionów oraz rankingu Top 5 produktów (analiza Pareto).
- **Interaktywna wizualizacja danych:** Wykres słupkowy sprzedaży i zysku według regionów (`Chart.js`) z dynamicznym filtrowaniem po regionie i zakresie dat.
- **Zarządzanie historią importów:** Możliwość cofnięcia i usunięcia całej paczki importu jednym kliknięciem (`cascadeOnDelete`).

---

## Jakość i testy automatyczne QA (`PHPUnit`)

Projekt zawiera zestaw testów integracyjnych (`tests/Feature/SalesDashboardTest.php`) uruchamianych poleceniem `php artisan test`:

1. `test_user_can_import_valid_csv_and_see_calculated_kpi` — weryfikuje poprawność procesu ETL, zapisu w bazie oraz obliczeń wskaźników KPI.
2. `test_invalid_file_type_is_rejected_during_import` — test negatywny sprawdzający odrzucanie niepoprawnych formatów plików.
3. `test_user_cannot_delete_another_users_import_batch` — test bezpieczeństwa potwierdzający izolację danych między użytkownikami (`403 Forbidden`).

---

## Stack technologiczny

- **Backend:** PHP 8.3, Laravel 13, Eloquent ORM, SQLite / MySQL
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js
- **Testy i wdrożenie:** PHPUnit, Docker, Render.com
