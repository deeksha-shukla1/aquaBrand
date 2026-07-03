@extends('layouts.app')
@section('title', 'Product Details')
@section('page-title', 'Product Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">{{ $product->product_name }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-box-seam me-2"></i>Product Information</h6>
    <table class="table table-borderless table-sm mb-0">
        <tr><th width="40%">Product Name</th><td class="fw-semibold">{{ $product->product_name }}</td></tr>
        <tr><th>Product Type</th>
            <td>
                <span class="badge bg-{{ $product->product_type === 'custom' ? 'warning text-dark' : 'info text-dark' }}">
                    {{ ucfirst($product->product_type) }}
                </span>
            </td>
        </tr>
        <tr><th>Bottle Shape</th><td>{{ ucfirst($product->bottle_shape) }}</td></tr>
        <tr><th>Bottle Capacity</th><td>{{ $product->bottle_capacity }}</td></tr>
        <tr><th>Unit Price</th><td class="fw-bold text-success fs-5">₹{{ number_format($product->unit_price, 2) }}</td></tr>
        <tr><th>Status</th>
            <td>
                <span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">
                    {{ ucfirst($product->status) }}
                </span>
            </td>
        </tr>
    </table>
</div>
</div>
</div>
@endsection
