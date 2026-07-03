@extends('layouts.app')
@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Edit Product</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Type</label>
                <select name="product_type" class="form-select">
                    <option value="standard" {{ old('product_type', $product->product_type) == 'standard' ? 'selected' : '' }}>Standard</option>
                    <option value="custom" {{ old('product_type', $product->product_type) == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Shape</label>
                <select name="bottle_shape" class="form-select">
                    @foreach(['round','square','premium'] as $shape)
                        <option value="{{ $shape }}" {{ old('bottle_shape', $product->bottle_shape) == $shape ? 'selected' : '' }}>{{ ucfirst($shape) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Capacity</label>
                <select name="bottle_capacity" class="form-select">
                    @foreach(['250ml','500ml','1L','2L'] as $cap)
                        <option value="{{ $cap }}" {{ old('bottle_capacity', $product->bottle_capacity) == $cap ? 'selected' : '' }}>{{ $cap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Unit Price (₹)</label>
                <input type="number" step="0.01" name="unit_price" class="form-control" value="{{ old('unit_price', $product->unit_price) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
@endsection
