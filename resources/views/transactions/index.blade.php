@extends('layouts.app')
@section('title', ucfirst($type))
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div>
                <h3 class="mb-1 text-capitalize">{{ $type }}</h3>
                @if(!empty($periodLabel))
                    <div class="text-muted small">{{ $periodLabel }}</div>
                @endif
            </div>
        </div>

        @if(!empty($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Transaction Number</th>
                        <th>Customer/Vendor</th>
                        <th class="text-end">Amount</th>
                        <th>Status</th>
                        <th>Attachment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>{{ $transaction['date'] ?? $transaction['transaction_date'] ?? '-' }}</td>
                            <td>{{ $transaction['invoice_number'] ?? $transaction['bill_number'] ?? $transaction['transaction_number'] ?? '-' }}</td>
                            <td>{{ $transaction['customer_name'] ?? $transaction['vendor_name'] ?? $transaction['contact_name'] ?? '-' }}</td>
                            <td class="text-end">{{ number_format((float)($transaction['total'] ?? $transaction['amount'] ?? $transaction['balance'] ?? 0), 2) }}</td>
                            <td>{{ $transaction['status'] ?? $transaction['payment_status'] ?? '-' }}</td>
                            <td>
                                @php
                                    $recordId = $transaction['invoice_id'] ?? $transaction['bill_id'] ?? $transaction['transaction_id'] ?? $transaction['id'] ?? null;
                                @endphp
                                @if($recordId)
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('transactions.attachment', ['type' => $type, 'recordId' => $recordId, 'year' => $year, 'month' => $month]) }}">
                                        Download
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No transactions found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="table-light fw-semibold">
                        <td colspan="3" class="text-end">Debit Total</td>
                        <td class="text-end">{{ number_format($debitTotal ?? 0, 2) }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr class="table-light fw-semibold">
                        <td colspan="3" class="text-end">Credit Total</td>
                        <td class="text-end">{{ number_format($creditTotal ?? 0, 2) }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
