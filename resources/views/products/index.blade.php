{{-- Extend the shared Bootstrap layout from laravel/ui --}}
@extends('layouts.app')

{{-- Page browser title --}}
@section('title', 'Products Catalog — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4">
    {{-- Page Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            
            <h1 class="h2 fw-bold mb-0">Footwear Catalog</h1>
            <p class="text-muted mb-0 fw-bold">
                Showing {{ $shoes->total() }} {{ \Illuminate\Support\Str::plural('pair', $shoes->total()) }} in inventory.
            </p>
        </div>

        <a href="{{ route('home.index') }}" class="btn btn-outline-secondary fw-bold fs-4">
            &larr; HOME
        </a>
    </div>

    {{-- Search & Category Filter Form (GET request so URLs are shareable/bookmarkable) --}}
    <form method="GET" action="{{ route('products.index') }}" class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                {{-- Keyword Search Input --}}
                <div class="col-md-6">
                    <label for="search" class="form-label fw-semibold">Search Name, Brand, or Colorway</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="e.g., Apex Runner, Kinetix, Obsidian..."
                    >
                </div>

                {{-- Category Dropdown --}}
                <div class="col-md-4">
                    <label for="category" class="form-label fw-semibold">Category</label>
                    <select id="category" name="category" class="form-select">
                        <option value="All" {{ ($selectedCategory === '' || $selectedCategory === 'All') ? 'selected' : '' }}>
                            All Categories
                        </option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" {{ $selectedCategory === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Submit & Reset Buttons --}}
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    @if ($search !== '' || ($selectedCategory !== '' && $selectedCategory !== 'All'))
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" title="Reset filters">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    {{-- Shoe Cards Grid --}}
    @if ($shoes->count() > 0)
        <div class="row g-4">
            @foreach ($shoes as $shoe)
                @php
                    // Support external HTTP(S) URLs, local public/ paths, or a clean placeholder fallback
                    $imageSource = $shoe->image_url
                        ? (str_starts_with($shoe->image_url, 'http') ? $shoe->image_url : asset($shoe->image_url))
                        : 'https://placehold.co/600x400/212529/ffffff?text=' . urlencode($shoe->name);
                @endphp

                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        {{-- Product Image --}}
                        <img
                            src="{{ $imageSource }}"
                            class="card-img-top object-fit-cover"
                            style="height: 210px;"
                            alt="{{ $shoe->name }} in {{ $shoe->colorway }}"
                        >

                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                {{-- Brand, Category & Featured Badge --}}
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-uppercase small fw-bold text-primary">
                                        {{ $shoe->brand }}
                                    </span>
                                    <div class="d-flex gap-1">
                                        @if ($shoe->is_featured)
                                            <span class="badge bg-warning text-dark">Featured</span>
                                        @endif
                                        <span class="badge bg-light text-dark border">
                                            {{ $shoe->category }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Shoe Title & Colorway --}}
                                <h2 class="h5 card-title fw-bold mb-1">{{ $shoe->name }}</h2>
                                <p class="text-muted small mb-3">{{ $shoe->colorway }}</p>

                                {{-- Key Shoe Attributes (Size & Stock) --}}
                                <ul class="list-unstyled small mb-3">
                                    <li><strong>Size:</strong> US {{ number_format((float) $shoe->size, 1) }}</li>
                                    <li>
                                        <strong>Stock:</strong>
                                        @if ($shoe->stock_quantity > 5)
                                            <span class="text-success fw-semibold">{{ $shoe->stock_quantity }} pairs available</span>
                                        @elseif ($shoe->stock_quantity > 0)
                                            <span class="text-warning-emphasis fw-semibold">Low stock ({{ $shoe->stock_quantity }} left)</span>
                                        @else
                                            <span class="text-danger fw-semibold">Out of stock</span>
                                        @endif
                                    </li>
                                </ul>
                            </div>

                            {{-- Price & View Details Action --}}
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                <span class="fs-5 fw-bold">${{ number_format((float) $shoe->price, 2) }}</span>
                                <a href="{{ route('products.show', $shoe) }}" class="btn btn-sm btn-outline-primary">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination Links (Bootstrap 5 style) --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $shoes->links('pagination::bootstrap-5') }}
        </div>
    @else
        {{-- Empty State when no shoes match search/filter --}}
        <div class="alert alert-light border text-center py-5 shadow-sm">
            <h2 class="h5 fw-bold">No shoes matched your filter</h2>
            <p class="text-muted mb-3">Try clearing your search keyword or switching categories.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Show All Shoes</a>
        </div>
    @endif
</div>
@endsection