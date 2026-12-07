@extends('layouts.app')

@section('title', 'Edit ' . $shoe->name . ' — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4" style="max-width: 820px;">
    <div class="mb-3">
        <a href="{{ route('admin.shoes.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Back to Inventory
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h1 class="h4 fw-bold mb-0">Edit Shoe: {{ $shoe->name }}</h1>
            <span class="badge bg-light text-dark border">ID #{{ $shoe->id }}</span>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.shoes.update', $shoe) }}" method="POST">
                @method('PUT')
              @include('admin.shoes.form_shoes', ['submitLabel' => 'Update Shoe'])
            </form>
        </div>
    </div>
</div>
@endsection