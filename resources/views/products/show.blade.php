@extends('layouts.app')

@section('title', $shoe->name . ' — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm fw-bold fs-4">
            &larr; Back to Catalog
        </a>
    </div>

    @php
        $imageSource = $shoe->image_url
            ? (str_starts_with($shoe->image_url, 'http') ? $shoe->image_url : asset($shoe->image_url))
            : 'https://placehold.co/800x500/212529/ffffff?text=' . urlencode($shoe->name);
    @endphp

    <div class="card shadow-sm border-0 mb-5">
        <div class="row g-0">
            <div class="col-md-6">
                <img
                    src="{{ $imageSource }}"
                    class="img-fluid rounded-start w-100 h-100 object-fit-cover"
                    style="min-height: 320px;"
                    alt="{{ $shoe->name }}"
                >
            </div>
            <div class="col-md-6">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="text-uppercase fw-bold text-primary">{{ $shoe->brand }}</span>
                        <span class="badge bg-light text-dark border">{{ $shoe->category }}</span>
                        @if ($shoe->is_featured)
                            <span class="badge bg-warning text-dark">Featured</span>
                        @endif
                    </div>

                    <h1 class="h2 fw-bold mb-2">{{ $shoe->name }}</h1>
                    <p class="fs-3 fw-bold text-dark mb-4">${{ number_format((float) $shoe->price, 2) }}</p>

                    <table class="table table-bordered small mb-4">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 35%;">Colorway</th>
                                <td>{{ $shoe->colorway }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Size</th>
                                <td>US {{ number_format((float) $shoe->size, 1) }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Availability</th>
                                <td>
                                    @if ($shoe->stock_quantity > 0)
                                        {{ $shoe->stock_quantity }} pairs in stock
                                    @else
                                        <span class="text-danger fw-semibold">Out of stock</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">SKU / ID</th>
                                <td>#SHOE-{{ str_pad((string) $shoe->id, 4, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <a href="{{ route('products.index') }}" class="btn btn-primary px-4 fs-4">
                        Browse More Kicks
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Shoes in Same Category --}}
    @if ($relatedShoes->count() > 0)
        <h2 class="h4 fw-bold mb-3">More in {{ $shoe->category }}</h2>
        <div class="row g-4">
            @foreach ($relatedShoes as $related)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <span class="text-uppercase small fw-bold text-primary">{{ $related->brand }}</span>
                            <h3 class="h5 fw-bold mt-1">{{ $related->name }}</h3>
                            <p class="text-muted small mb-2">{{ $related->colorway }} • US {{ number_format((float) $related->size, 1) }}</p>
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="fw-bold">${{ number_format((float) $related->price, 2) }}</span>
                                <a href="{{ route('products.show', $related) }}" class="btn btn-sm btn-outline-primary">
                                    View Item
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection