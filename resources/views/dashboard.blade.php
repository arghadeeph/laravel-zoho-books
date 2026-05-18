@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body"><div class="text-muted">Budgets</div><div class="fs-3">{{ \App\Models\Budget::count() }}</div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body"><div class="text-muted">Zoho Connected</div><div class="fs-3">{{ \App\Models\ZohoToken::exists() ? 'Yes' : 'No' }}</div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body"><div class="text-muted">SQLite</div><div class="fs-3">Ready</div></div></div>
    </div>
</div>
@endsection
