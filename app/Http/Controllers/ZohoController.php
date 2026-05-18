<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ZohoBooksService;

class ZohoController extends Controller
{
    private ZohoBooksService $zohoBooksService;

    public function __construct(ZohoBooksService $zohoBooksService)
    {
        $this->zohoBooksService = $zohoBooksService;
    }

    public function connect()
    {
        return redirect()->away($this->zohoBooksService->connectUrl());
    }

    public function callback(Request $request)
    {
        if ($request->filled('error')) {
            return response()->json([
                'message' => 'Zoho authorization failed.',
                'error' => $request->error,
            ], 400);
        }

        if (! $request->filled('code')) {
            return response()->json([
                'message' => 'Authorization code is missing.',
            ], 422);
        }

        try {
            $this->zohoBooksService->storeTokensFromAuthorizationCode($request->string('code'));
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Unable to retrieve Zoho tokens.',
                'error' => $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'message' => 'Zoho tokens saved successfully.',
        ]);
    }

    public function invoices()
    {
        try {
            $response = $this->zohoBooksService->getInvoices();
            $transactions = $this->zohoBooksService->extractRecords($response, 'invoices');

            return view('transactions.index', [
                'type' => 'invoices',
                'transactions' => $transactions,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('transactions.index', [
                'type' => 'invoices',
                'transactions' => [],
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function bills()
    {
        try {
            $response = $this->zohoBooksService->getBills();
            $transactions = $this->zohoBooksService->extractRecords($response, 'bills');

            return view('transactions.index', [
                'type' => 'bills',
                'transactions' => $transactions,
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return view('transactions.index', [
                'type' => 'bills',
                'transactions' => [],
                'error' => $e->getMessage(),
            ]);
        }
    }
}
