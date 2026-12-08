<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SalesAnalyticsService
{
    public function getKpiSummary(int $userId, ?string $region = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $query = Sale::where('user_id', $userId)
            ->when($region, fn ($q) => $q->where('region', $region))
            ->when($dateFrom, fn ($q) => $q->whereDate('sale_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('sale_date', '<=', $dateTo));

        $totals = $query->selectRaw('
            COALESCE(SUM(revenue), 0) as total_revenue,
            COALESCE(SUM(cost), 0) as total_cost,
            COALESCE(SUM(quantity), 0) as total_quantity,
            COUNT(*) as transactions_count
        ')->first();

        $revenue = (float) $totals->total_revenue;
        $cost = (float) $totals->total_cost;
        $transactions = (int) $totals->transactions_count;

        $profit = $revenue - $cost;
        $marginPercent = $revenue > 0 ? round(($profit / $revenue) * 100, 2) : 0;
        $avgOrderValue = $transactions > 0 ? round($revenue / $transactions, 2) : 0;

        return [
            'revenue' => $revenue,
            'cost' => $cost,
            'profit' => $profit,
            'margin_percent' => $marginPercent,
            'quantity' => (int) $totals->total_quantity,
            'transactions' => $transactions,
            'avg_order_value' => $avgOrderValue,
        ];
    }

    public function getSalesByRegion(int $userId): Collection
    {
        return Sale::where('user_id', $userId)
            ->select('region', DB::raw('SUM(revenue) as total_revenue'), DB::raw('SUM(revenue - cost) as total_profit'))
            ->groupBy('region')
            ->orderByDesc('total_revenue')
            ->get();
    }

    public function getTopProductsPareto(int $userId, int $limit = 5): Collection
    {
        return Sale::where('sales.user_id', $userId)
            ->join('products', 'sales.product_id', '=', 'products.id')
            ->select(
                'products.name',
                'products.category',
                DB::raw('SUM(sales.quantity) as total_quantity'),
                DB::raw('SUM(sales.revenue) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.category')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();
    }
}
