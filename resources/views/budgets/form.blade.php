@php($item = $budget ?? null)
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Category Name</label>
        <input class="form-control" name="category_name" value="{{ old('category_name', $item->category_name ?? '') }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Year</label>
        <input class="form-control" name="year" value="{{ old('year', $item->year ?? date('Y')) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Month</label>
        <input class="form-control" name="month" value="{{ old('month', $item->month ?? date('n')) }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">Amount</label>
        <input class="form-control" name="amount" value="{{ old('amount', $item->amount ?? '') }}">
    </div>
</div>
