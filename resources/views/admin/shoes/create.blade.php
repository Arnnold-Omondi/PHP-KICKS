@extends('layouts.app')

@section('title', 'Add New Shoe — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4" style="max-width: 820px;">
    <div class="mb-3">
        <a href="{{ route('admin.shoes.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Back to Inventory
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold mb-0">Add New Shoe to Inventory</h1>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.shoes.store') }}" method="POST">
            @include('admin.shoes.form_shoes', ['submitLabel' => 'Create Shoe'])
            </form>
        </div>
    </div>
</div>
@endsection