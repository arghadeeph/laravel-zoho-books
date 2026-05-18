@extends('layouts.app')
@section('title', 'Budgets')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Budgets</h3>
    <a href="{{ route('budgets.create') }}" class="btn btn-primary">Create Budget</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input class="form-control" name="search" placeholder="Search category" value="{{ request('search') }}"></div>
    <div class="col-md-2"><input class="form-control" name="year" placeholder="Year" value="{{ request('year') }}"></div>
    <div class="col-md-2"><input class="form-control" name="month" placeholder="Month" value="{{ request('month') }}"></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button></div>
</form>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Category</th><th>Year</th><th>Month</th><th class="text-end">Amount</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($budgets as $budget)
                <tr>
                    <td>{{ $budget->category_name }}</td>
                    <td>{{ $budget->year }}</td>
                    <td>{{ $budget->month }}</td>
                    <td class="text-end">{{ number_format($budget->amount, 2) }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('budgets.edit', $budget) }}">Edit</a>
                        <form class="d-inline" method="POST" action="{{ route('budgets.destroy', $budget) }}" onsubmit="return confirm('Delete this budget?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No budgets found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $budgets->links() }}</div>
@endsection
