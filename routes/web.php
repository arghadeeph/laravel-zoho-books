<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ZohoController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/zoho/connect', [ZohoController::class, 'connect'])->name('zoho.connect');
Route::get('/zoho/callback', [ZohoController::class, 'callback'])->name('zoho.callback');

Route::resource('budgets', BudgetController::class)->except(['show']);

Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
Route::get('/transactions/{type}', [TransactionController::class, 'show'])->name('transactions.show');
Route::get('/transactions/{type}/{recordId}/attachment', [TransactionController::class, 'downloadAttachment'])->name('transactions.attachment');

Route::get('/zoho/invoices', [ZohoController::class, 'invoices'])->name('zoho.invoices');
Route::get('/zoho/bills', [ZohoController::class, 'bills'])->name('zoho.bills');
