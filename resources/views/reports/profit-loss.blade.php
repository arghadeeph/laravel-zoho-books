@extends('layouts.app')
@section('title', 'Profit & Loss Variance')
@push('styles')
<style>
    .erp-report-wrap {
        max-width: 1080px;
        margin: 0 auto;
    }
    .erp-sheet {
        background: #ffffff;
        border: 1px solid #d7dee8;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        padding: 18px 18px 24px;
    }
    .erp-title {
        font-family: Georgia, "Times New Roman", serif;
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        text-decoration: underline;
        margin-bottom: 16px;
        color: #111827;
    }
    .erp-table {
        table-layout: fixed;
        width: 100%;
        border-collapse: collapse;
        font-size: 16px;
    }
    .erp-table th,
    .erp-table td {
        border: 1px solid #c9d2de;
        padding: 3px 6px;
        text-align: center;
        vertical-align: middle;
    }
    .erp-head {
        background: linear-gradient(180deg, #1f3c88 0%, #142a61 100%);
        color: #fff;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 18px;
        font-weight: 600;
        line-height: 1.15;
        height: 74px;
    }
    .erp-subhead {
        font-size: 12px;
        font-weight: 700;
        background: #f4f7fb;
        color: #374151;
    }
    .erp-section {
        font-family: Georgia, "Times New Roman", serif;
        font-size: 18px;
        font-weight: 500;
        background: #f9fbfe;
        color: #1f2937;
    }
    .erp-total {
        font-weight: 700;
        font-family: Georgia, "Times New Roman", serif;
        background: #eef4ff;
    }
    .erp-label {
        text-align: left !important;
        padding-left: 12px !important;
        font-family: Georgia, "Times New Roman", serif;
        font-size: 18px;
    }
    .erp-num {
        text-align: right !important;
        padding-right: 10px !important;
        font-family: Arial, Helvetica, sans-serif;
        font-weight: 700;
        letter-spacing: 0.1px;
    }
    .erp-link {
        color: #1d4ed8;
        text-decoration: none;
    }
    .erp-link:hover {
        text-decoration: underline;
    }
    .neg {
        color: #b91c1c;
    }
</style>
@endpush
@section('content')
<div class="erp-report-wrap">
    <div class="mb-3">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-sm-3 col-md-2">
                <label class="form-label">Year</label>
                <input class="form-control" name="year" value="{{ $year }}">
            </div>
            <div class="col-sm-3 col-md-2">
                <label class="form-label">Month</label>
                <input class="form-control" name="month" value="{{ $month }}">
            </div>
            <div class="col-sm-3 col-md-2">
                <button class="btn btn-primary w-100">Run Report</button>
            </div>
        </form>
    </div>

    @if(!empty($error))
        <div class="alert alert-danger">{{ $error }}</div>
    @endif

    @if(isset($report) && $report)
    <div class="erp-sheet">
        <div class="erp-title">Profit & Loss Variance Report</div>
        <div class="text-center text-muted mb-3">{{ $report['period_label'] }}</div>
        <div class="table-responsive">
            <table class="erp-table">
                <colgroup>
                    <col style="width: 54%">
                    <col style="width: 15%">
                    <col style="width: 15%">
                    <col style="width: 16%">
                </colgroup>
                <thead>
                    <tr class="erp-head">
                        <th>Profit & Loss</th>
                        <th>Actual</th>
                        <th>Budget</th>
                        <th>Variance</th>
                    </tr>
                    <tr class="erp-subhead">
                        <th></th>
                        <th>A</th>
                        <th>B</th>
                        <th>C = A - B</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($report['rows'] as $row)
                        @if(($row['type'] ?? '') === 'section')
                            <tr>
                                <td class="erp-section text-start ps-3">{{ $row['label'] }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @elseif(($row['type'] ?? '') === 'total')
                            <tr class="erp-total">
                                <td class="erp-label">{{ $row['label'] }}</td>
                                <td class="erp-num">{{ number_format($row['actual'], 0) }}</td>
                                <td class="erp-num">{{ number_format($row['budget'], 0) }}</td>
                                <td class="erp-num {{ $row['variance'] < 0 ? 'neg' : '' }}">{{ number_format($row['variance'], 0) }}</td>
                            </tr>
                        @else
                            <tr>
                                <td class="erp-label">{{ $row['label'] }}</td>
                                <td class="erp-num">
                                    <a class="erp-link" href="{{ route('transactions.show', [
                                        'type' => $row['label'] === 'Cost of Goods Sold' ? 'bills' : 'invoices',
                                        'year' => $year,
                                        'month' => $month,
                                    ]) }}">
                                        {{ number_format($row['actual'], 0) }}
                                    </a>
                                </td>
                                <td class="erp-num">{{ number_format($row['budget'], 0) }}</td>
                                <td class="erp-num {{ $row['variance'] < 0 ? 'neg' : '' }}">{{ number_format($row['variance'], 0) }}</td>
                            </tr>
                        @endif
                    @endforeach
                    <tr class="erp-total">
                        <td class="erp-label">Net Profit/Loss</td>
                        <td class="erp-num">{{ number_format($report['totals']['actual'], 0) }}</td>
                        <td class="erp-num">{{ number_format($report['totals']['budget'], 0) }}</td>
                        <td class="erp-num {{ $report['totals']['variance'] < 0 ? 'neg' : '' }}">{{ number_format($report['totals']['variance'], 0) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
