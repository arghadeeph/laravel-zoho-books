@extends('layouts.app')
@section('title', 'Create Budget')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Create Budget</h3>
        <form method="POST" action="{{ route('budgets.store') }}">
            @csrf
            @include('budgets.form')
            <button class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection
