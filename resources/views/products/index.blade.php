@extends('layouts.app')
@section('title', 'Products')
@section('page-title', 'Product Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Products</h5><small class="text-muted">Manage bottle products</small></div>
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Product</a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Type</th><th>Shape</th><th>Capacity</th><th>Unit Price</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="fw-semibold">{{ $product->product_name }}</td>
                    <td><span class="badge bg-{{ $product->product_type === 'custom' ? 'warning text-dark' : 'info text-dark' }}">{{ ucfirst($product->product_type) }}</span></td>
                    <td>{{ ucfirst($product->bottle_shape) }}</td>
                    <td>{{ $product->bottle_capacity }}</td>
                    <td>₹{{ number_format($product->unit_price, 2) }}</td>
                    <td><span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($product->status) }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('products.toggle-status', $product) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline-{{ $product->status === 'active' ? 'secondary' : 'success' }}" title="{{ $product->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="bi bi-{{ $product->status === 'active' ? 'toggle-on' : 'toggle-off' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="p-3 border-top">{{ $products->links() }}</div>
    @endif
</div>
@endsection
