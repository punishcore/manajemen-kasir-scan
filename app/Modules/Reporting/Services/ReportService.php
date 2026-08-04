<?php

namespace App\Modules\Reporting\Services;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Dashboard summary: today + this month totals.
     *
     * @return array{today_revenue: float, today_transactions: int, monthly_revenue: float, monthly_transactions: int}
     */
    public function dashboardSummary(): array
    {
        $today = today();
        $monthStart = now()->startOfMonth();

        $todayData = Transaction::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->selectRaw('COALESCE(SUM(grand_total), 0) as revenue, COUNT(*) as count')
            ->first();

        $monthData = Transaction::where('status', 'completed')
            ->where('created_at', '>=', $monthStart)
            ->selectRaw('COALESCE(SUM(grand_total), 0) as revenue, COUNT(*) as count')
            ->first();

        return [
            'today_revenue'        => (float) $todayData->revenue,
            'today_transactions'   => (int) $todayData->count,
            'monthly_revenue'      => (float) $monthData->revenue,
            'monthly_transactions' => (int) $monthData->count,
        ];
    }

    /**
     * Sales totals per day for the last N days.
     *
     * @return Collection<int, array{date: string, total: float, count: int}>
     */
    public function salesChart(int $days = 7): Collection
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = Transaction::where('status', 'completed')
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as date, SUM(grand_total) as total, COUNT(*) as count')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        // Fill missing days with 0
        return collect(range(0, $days - 1))->map(function ($offset) use ($start, $rows) {
            $date    = $start->copy()->addDays($offset)->toDateString();
            $row     = $rows->get($date);

            return [
                'date'  => $date,
                'total' => $row ? (float) $row->total : 0.0,
                'count' => $row ? (int) $row->count : 0,
            ];
        });
    }

    /**
     * Products with stock at or below their threshold.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, Product>
     */
    public function lowStockProducts(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::whereColumn('stock', '<=', 'low_stock_threshold')
            ->where('is_active', true)
            ->orderBy('stock')
            ->limit(20)
            ->get();
    }

    /**
     * Paginated sales report between two dates.
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator<Transaction>
     */
    public function salesReport(string $dateFrom, string $dateTo, int $perPage = 30)
    {
        // Cap range to 1 year to avoid heavy queries
        $from = Carbon::parse($dateFrom)->startOfDay();
        $to   = Carbon::parse($dateTo)->min($from->copy()->addYear())->endOfDay();

        return Transaction::with(['user', 'items'])
            ->where('status', 'completed')
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->paginate($perPage);
    }
}
