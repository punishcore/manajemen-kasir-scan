<?php

namespace App\Modules\Reporting\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Reporting\Services\ReportService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reportService) {}

    public function dashboard(): Response
    {
        return Inertia::render('Dashboard/Index', [
            'summary'            => $this->reportService->dashboardSummary(),
            'sales_chart'        => $this->reportService->salesChart(7),
            'low_stock_products' => $this->reportService->lowStockProducts(),
        ]);
    }

    public function index(Request $request): Response
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo   = $request->input('date_to', now()->toDateString());

        // Validate date range (max 1 year)
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to'   => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return Inertia::render('Reporting/Index', [
            'transactions' => $this->reportService->salesReport($dateFrom, $dateTo),
            'filters'      => compact('dateFrom', 'dateTo'),
        ]);
    }
}
