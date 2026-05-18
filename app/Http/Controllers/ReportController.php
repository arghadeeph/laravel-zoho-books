<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function profitLoss(Request $request)
    {
        $year = $request->integer('year', now()->year);
        $month = $request->integer('month', now()->month);

        try {
            $report = $this->reportService->buildProfitLossVariance($year, $month);
        } catch (\Throwable $e) {
            return view('reports.profit-loss', [
                'year' => $year,
                'month' => $month,
                'report' => null,
                'error' => $e->getMessage(),
            ]);
        }

        return view('reports.profit-loss', compact('year', 'month', 'report'));
    }
}
