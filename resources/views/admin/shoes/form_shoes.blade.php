{{-- Shared form fields for Create and Edit Shoe views --}}
@csrf

<div class="row g-3">
    {{-- Shoe Name --}}
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Shoe Name <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $shoe->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="e.g., Air Force 1"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Brand --}}
    <div class="col-md-6">
        <label for="brand" class="form-label fw-semibold">Brand <span class="text-danger">*</span></label>
        <input
            type="text"
            id="brand"
            name="brand"
            value="{{ old('brand', $shoe->brand ?? '') }}"
            class="form-control @error('brand') is-invalid @enderror"
            placeholder="e.g., Nike, Adidas, Timberlands"
            required
        >
        @error('brand')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Category --}}
    <div class="col-md-4">
        <label for="category" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
        <input
            type="text"
            id="category"
            name="category"
            value="{{ old('category', $shoe->category ?? '') }}"
            class="form-control @error('category') is-invalid @enderror"
            placeholder="e.g., Running, Lifestyle, Sneaker"
            required
        >
        @error('category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Colorway --}}
    <div class="col-md-4">
        <label for="colorway" class="form-label fw-semibold">Colorway <span class="text-danger">*</span></label>
        <input
            type="text"
            id="colorway"
            name="colorway"
            value="{{ old('colorway', $shoe->colorway ?? '') }}"
            class="form-control @error('colorway') is-invalid @enderror"
            placeholder="e.g., Black & White"
            required
        >
        @error('colorway')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- US Size --}}
    <div class="col-md-4">
        <label for="size" class="form-label fw-semibold">US Size <span class="text-danger">*</span></label>
        <input
            type="number"
            step="0.5"
            min="1"
            max="25"
            id="size"
            name="size"
            value="{{ old('size', $shoe->size ?? '') }}"
            class="form-control @error('size') is-invalid @enderror"
            placeholder="e.g., 10.5"
            required
        >
        @error('size')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Price --}}
    <div class="col-md-4">
        <label for="price" class="form-label fw-semibold">Price (USD) <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">$</span>
            <input
                type="number"
                step="0.01"
                min="0"
                id="price"
                name="price"
                value="{{ old('price', $shoe->price ?? '') }}"
                class="form-control @error('price') is-invalid @enderror"
                placeholder="149.99"
                required
            >
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Stock Quantity --}}
    <div class="col-md-4">
        <label for="stock_quantity" class="form-label fw-semibold">Stock Quantity <span class="text-danger">*</span></label>
        <input
            type="number"
            min="0"
            step="1"
            id="stock_quantity"
            name="stock_quantity"
            value="{{ old('stock_quantity', $shoe->stock_quantity ?? 0) }}"
            class="form-control @error('stock_quantity') is-invalid @enderror"
            required
        >
        @error('stock_quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Featured Checkbox --}}
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check mb-2">
            <input
                class="form-check-input"
                type="checkbox"
                id="is_featured"
                name="is_featured"
                value="1"
                {{ old('is_featured', $shoe->is_featured ?? false) ? 'checked' : '' }}
            >
            <label class="form-check-label fw-semibold" for="is_featured">
                Feature on Storefront Home
            </label>
        </div>
    </div>

    {{-- Direct Image URL --}}
    <div class="col-12">
        <label for="image_url" class="form-label fw-semibold">Direct Image URL (Optional)</label>
        <input
            type="url"
            id="image_url"
            name="image_url"
            value="{{ old('image_url', $shoe->image_url ?? '') }}"
            class="form-control @error('image_url') is-invalid @enderror"
            placeholder="https://images.unsplash.com/photo-..."
        >
        <div class="form-text">
            Right-click a stock photo on Unsplash or Pexels and choose <strong>Copy image address</strong>.
        </div>
        @error('image_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
    <a href="{{ route('admin.shoes.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary px-4">
        {{ $submitLabel ?? 'Save Shoe' }}
    </button>
</div>