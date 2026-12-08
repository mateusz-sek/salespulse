<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportCsvRequest;
use App\Models\ImportBatch;
use App\Models\Sale;
use App\Services\CsvImportService;
use App\Services\SalesAnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesDashboardController extends Controller
{
    public function __construct(
        private CsvImportService $csvImportService,
        private SalesAnalyticsService $analyticsService
    ) {}

    public function index(Request $request): View
    {
        $userId = auth()->id();

        $region = $request->query('region');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $kpi = $this->analyticsService->getKpiSummary($userId, $region, $dateFrom, $dateTo);
        $salesByRegion = $this->analyticsService->getSalesByRegion($userId);
        $topProducts = $this->analyticsService->getTopProductsPareto($userId, 5);

        $regions = Sale::where('user_id', $userId)->distinct()->pluck('region');
        $batches = ImportBatch::where('user_id', $userId)->latest()->get();

        return view('dashboard', compact(
            'kpi',
            'salesByRegion',
            'topProducts',
            'regions',
            'batches',
            'region',
            'dateFrom',
            'dateTo'
        ));
    }

    public function import(ImportCsvRequest $request): RedirectResponse
    {
        $batch = $this->csvImportService->import(
            $request->file('csv_file'),
            auth()->id()
        );

        return redirect()
            ->route('dashboard')
            ->with('status', "Zaimportowano {$batch->rows_count} wierszy z pliku {$batch->filename}.");
    }

    public function destroyBatch(ImportBatch $batch): RedirectResponse
    {
  
        if ($batch->user_id !== auth()->id()) {
            abort(403);
        }
        $batch->delete();
        return redirect()
            ->route('dashboard')
            ->with('status', 'Usunięto paczkę importu oraz powiązane transakcje.');
    }
}
