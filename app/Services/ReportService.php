<?php

namespace App\Services;

use App\Models\Budget;

class ReportService
{
    private ZohoBooksService $zohoBooksService;

    public function __construct(ZohoBooksService $zohoBooksService)
    {
        $this->zohoBooksService = $zohoBooksService;
    }

    public function buildProfitLossVariance(int $year, int $month): array
    {
        $response = $this->zohoBooksService->getProfitLoss([
            'from_date' => sprintf('%04d-%02d-01', $year, $month),
            'to_date' => date('Y-m-t', strtotime(sprintf('%04d-%02d-01', $year, $month))),
            'basis' => 'accrual',
        ]);

        $actuals = $this->extractActuals($response['profit_and_loss'] ?? []);

        $sections = [
            [
                'heading' => 'Operating Income',
                'rows' => ['Sales'],
            ],
            [
                'heading' => 'Cost of Goods Sold',
                'rows' => ['Cost of Goods Sold'],
            ],
            [
                'heading' => 'Net Profit/Loss',
                'rows' => ['Net Profit/Loss'],
            ],
        ];

        $rows = [];
        $salesBudget = 0.0;
        $cogsBudget = 0.0;
        $netProfitActual = (float) ($actuals['Net Profit/Loss'] ?? 0);

        foreach ($sections as $section) {
            $rows[] = [
                'type' => 'section',
                'label' => $section['heading'],
            ];

            $sectionActual = 0.0;
            $sectionBudget = 0.0;

            foreach ($section['rows'] as $accountName) {
                $actual = (float) ($actuals[$accountName] ?? 0);
                $budget = (float) Budget::query()
                    ->where('year', $year)
                    ->where('month', $month)
                    ->where('category_name', $accountName)
                    ->sum('amount');
                $variance = $actual - $budget;

                $rows[] = [
                    'type' => 'line',
                    'label' => $accountName,
                    'actual' => $actual,
                    'budget' => $budget,
                    'variance' => $variance,
                ];

                $sectionActual += $actual;
                $sectionBudget += $budget;

                if ($accountName === 'Sales') {
                    $salesBudget = $budget;
                }

                if ($accountName === 'Cost of Goods Sold') {
                    $cogsBudget = $budget;
                }
            }

            if ($section['heading'] !== 'Net Profit/Loss') {
                $rows[] = [
                    'type' => 'total',
                    'label' => 'Total for ' . $section['heading'],
                    'actual' => $sectionActual,
                    'budget' => $sectionBudget,
                    'variance' => $sectionActual - $sectionBudget,
                ];
            }
        }

        $netProfitBudget = $salesBudget - $cogsBudget;

        $totals = [
            'actual' => $netProfitActual,
            'budget' => $netProfitBudget,
            'variance' => $netProfitActual - $netProfitBudget,
        ];

        return [
            'rows' => $rows,
            'totals' => $totals,
            'period_label' => $this->periodLabel($year, $month),
        ];
    }

    private function extractActuals(array $report): array
    {
        $values = [];
        foreach ($report as $section) {
            $this->walkProfitLossSection($section, $values);
        }

        return $values;
    }

    private function walkProfitLossSection(array $section, array &$values): void
    {
        $name = $section['name'] ?? null;
        $total = $section['total'] ?? null;

        if ($name !== null && is_numeric($total)) {
            $values[$name] = (float) $total;
        }

        if (! empty($section['account_transactions']) && is_array($section['account_transactions'])) {
            foreach ($section['account_transactions'] as $child) {
                $this->walkProfitLossSection($child, $values);
            }
        }
    }

    private function periodLabel(int $year, int $month): string
    {
        return date('F Y', strtotime(sprintf('%04d-%02d-01', $year, $month)));
    }
}
