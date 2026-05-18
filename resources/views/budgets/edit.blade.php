@extends('layouts.app')
@section('title', 'Edit Budget')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Edit Budget</h3>
        <form method="POST" action="{{ route('budgets.update', $budget) }}">
            @csrf @method('PUT')
            @include('budgets.form', ['budget' => $budget])
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
