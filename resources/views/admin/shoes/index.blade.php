@extends('layouts.app')

@section('title', 'Admin Inventory — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4">
    {{-- Header & Add Shoe CTA --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <span class="badge bg-dark mb-1">Page 3 • Admin CRUD</span>
            <h1 class="h2 fw-bold mb-0">Footwear Inventory Manager</h1>
            <p class="text-muted mb-0">Add, update, or remove pairs in the <code>shoes</code> database table</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                View Public Catalog
            </a>
            <a href="{{ route('admin.shoes.create') }}" class="btn btn-primary">
                + Add New Shoe
            </a>
        </div>
    </div>

    {{-- Flash Success Alert after Create / Update / Delete --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Inventory Table Card --}}
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 72px;">Image</th>
                        <th>Shoe & Colorway</th>
                        <th>Brand</th>
                        <th>Category</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shoes as $shoe)
                        @php
                            $fallbackImg = 'https://placehold.co/120x80/212529/ffffff?text=Shoe';
                            $thumb = $shoe->image_url
                                ? (str_starts_with($shoe->image_url, 'http') ? $shoe->image_url : asset($shoe->image_url))
                                : $fallbackImg;
                        @endphp
                        <tr>
                            <td>
                                <img
                                    src="{{ $thumb }}"
                                    onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                                    alt="{{ $shoe->name }}"
                                    class="rounded object-fit-cover"
                                    style="width: 60px; height: 42px;"
                                >
                            </td>
                            <td>
                                <div class="fw-bold">{{ $shoe->name }}</div>
                                <small class="text-muted">{{ $shoe->colorway }}</small>
                            </td>
                            <td>{{ $shoe->brand }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $shoe->category }}</span></td>
                            <td>US {{ number_format((float) $shoe->size, 1) }}</td>
                            <td class="fw-semibold">${{ number_format((float) $shoe->price, 2) }}</td>
                            <td>
                                @if ($shoe->stock_quantity > 5)
                                    <span class="badge bg-success-subtle text-success-emphasis">{{ $shoe->stock_quantity }}</span>
                                @elseif ($shoe->stock_quantity > 0)
                                    <span class="badge bg-warning-subtle text-warning-emphasis">{{ $shoe->stock_quantity }} (Low)</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger-emphasis">0 (Out)</span>
                                @endif
                            </td>
                            <td>
                                @if ($shoe->is_featured)
                                    <span class="badge bg-primary">Yes</span>
                                @else
                                    <span class="text-muted small">No</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.shoes.edit', $shoe) }}" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    {{-- Delete requires a POST form spoofed as DELETE with @csrf --}}
                                    <form
                                        action="{{ route('admin.shoes.destroy', $shoe) }}"
                                        method="POST"
                                        onsubmit="return confirm('Delete {{ addslashes($shoe->name) }} from inventory?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                No shoes in inventory yet. Click <strong>+ Add New Shoe</strong> to create your first item.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $shoes->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection