@extends('layouts.app')
@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Add New Product</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" value="{{ old('product_name') }}" required>
            @error('product_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Type <span class="text-danger">*</span></label>
                <select name="product_type" class="form-select" required>
                    <option value="standard" {{ old('product_type') == 'standard' ? 'selected' : '' }}>Standard</option>
                    <option value="custom" {{ old('product_type') == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Shape <span class="text-danger">*</span></label>
                <select name="bottle_shape" class="form-select" required>
                    <option value="round" {{ old('bottle_shape') == 'round' ? 'selected' : '' }}>Round</option>
                    <option value="square" {{ old('bottle_shape') == 'square' ? 'selected' : '' }}>Square</option>
                    <option value="premium" {{ old('bottle_shape') == 'premium' ? 'selected' : '' }}>Premium</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Capacity <span class="text-danger">*</span></label>
                <select name="bottle_capacity" class="form-select" required>
                    @foreach(['250ml','500ml','1L','2L'] as $cap)
                        <option value="{{ $cap }}" {{ old('bottle_capacity') == $cap ? 'selected' : '' }}>{{ $cap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Unit Price (₹) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="unit_price" class="form-control @error('unit_price') is-invalid @enderror"
                       value="{{ old('unit_price') }}" required min="0">
                @error('unit_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Save Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
@endsection
