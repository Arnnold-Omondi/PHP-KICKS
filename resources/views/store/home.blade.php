@extends('layouts.app')

@section('title', 'Home — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4">
    {{-- Banner --}}
    <div class="mb-5 text-center">
        <h1 class="display-5 fw-bold mb-4">Sneakers that move with you.</h1>

        <img 
            src="{{ asset('images/image.jpg') }}"
            class="img-fluid mb-4"
            style="max-width: 2080px; width: 100%; height: 300px;"
            alt="Major sneaker brands">

        <div>
            <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg px-4">
                View All Sneakers
            </a>
        </div>
    </div>

    {{-- Sneaker List --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h2 class="h4 fw-bold mb-3">Available Sneakers</h2>
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 110px;">Photo</th>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($viewData['sneakers'] as $sneaker)
                        <tr>
                            <td>
                                @if ($sneaker->image_url)
                                <img
                                    src="{{ $sneaker->image_url }}"
                                    alt="{{ $sneaker->name }}"
                                    class="rounded"
                                    style="width: 96px; height: 72px; object-fit: cover;">
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $sneaker->name }}</td>
                            <td>{{ $sneaker->brand }}</td>
                            <td>${{ number_format($sneaker->price, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                No sneakers available right now.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection