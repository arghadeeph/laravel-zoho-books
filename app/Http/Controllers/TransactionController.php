<?php

namespace App\Http\Controllers;

use App\Services\ZohoBooksService;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    private ZohoBooksService $zohoBooksService;

    public function __construct(ZohoBooksService $zohoBooksService)
    {
        $this->zohoBooksService = $zohoBooksService;
    }

    public function show(Request $request, string $type)
    {
        $year = $request->integer('year');
        $month = $request->integer('month');

        try {
            $data = $this->zohoBooksService->getTransactionsByType($type, [
                'page' => $request->integer('page', 1),
            ]);
        } catch (\Throwable $e) {
            return view('transactions.index', [
                'type' => $type,
                'transactions' => [],
                'year' => $year,
                'month' => $month,
                'error' => $e->getMessage(),
            ]);
        }

        $records = $this->zohoBooksService->extractRecords($data, $type);

        if ($year && $month) {
            $records = $this->zohoBooksService->filterRecordsByMonth($records, $year, $month);
        }

        $totalAmount = array_reduce($records, function ($carry, array $record) {
            return $carry + (float) ($record['total'] ?? $record['amount'] ?? $record['balance'] ?? 0);
        }, 0.0);

        $debitTotal = $type === 'invoices' ? $totalAmount : 0.0;
        $creditTotal = $type === 'bills' ? $totalAmount : 0.0;

        $periodLabel = $year && $month
            ? sprintf('01/%02d/%04d - %02d/%02d/%04d', $month, $year, $month, (int) date('t', strtotime(sprintf('%04d-%02d-01', $year, $month))), $year)
            : null;

        return view('transactions.index', [
            'type' => $type,
            'transactions' => $records,
            'year' => $year,
            'month' => $month,
            'periodLabel' => $periodLabel,
            'debitTotal' => $debitTotal,
            'creditTotal' => $creditTotal,
            'error' => null,
        ]);
    }

    public function downloadAttachment(Request $request, string $type, string $recordId)
    {
        try {
            $response = $this->zohoBooksService->downloadAttachment($type, $recordId);
        } catch (\Throwable $e) {
            abort(404, $e->getMessage());
        }

        if (! $response->successful() || $response->body() === '') {
            abort(404, 'Attachment not found for this record.');
        }

        $contentType = strtolower($response->header('Content-Type', 'application/octet-stream'));
        $disposition = $response->header('Content-Disposition', '');
        $filename = 'attachment-' . $recordId . $this->guessExtension($contentType);

        if (preg_match('/filename="?([^";]+)"?/i', $disposition, $matches)) {
            $filename = $matches[1];
        }

        $binary = $response->body();

        if ($this->looksLikeErrorPayload($binary)) {
            abort(500, 'Zoho returned a non-file response for this attachment.');
        }

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, $filename, [
            'Content-Type' => $contentType,
        ]);
    }

    private function looksLikeErrorPayload(string $binary): bool
    {
        $trimmed = ltrim($binary);

        return str_starts_with($trimmed, '{')
            || str_starts_with($trimmed, '[')
            || str_starts_with($trimmed, '<!doctype')
            || str_starts_with($trimmed, '<html');
    }

    private function guessExtension(string $contentType): string
    {
        if (str_contains($contentType, 'pdf')) {
            return '.pdf';
        }

        if (str_contains($contentType, 'jpeg') || str_contains($contentType, 'jpg')) {
            return '.jpg';
        }

        if (str_contains($contentType, 'png')) {
            return '.png';
        }

        if (str_contains($contentType, 'bmp')) {
            return '.bmp';
        }

        if (str_contains($contentType, 'gif')) {
            return '.gif';
        }

        return '.bin';
    }
}
