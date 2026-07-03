@extends('layouts.app')
@section('title', 'Orders')
@section('page-title', 'Order Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Orders</h5><small class="text-muted">Manage all orders</small></div>
    <a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Create Order</a>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('orders.index') }}" method="GET" class="row g-2">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control form-select-sm" placeholder="Search order number..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                @foreach(['pending'=>'Pending','in_production'=>'In Production','ready'=>'Ready','delivered'=>'Delivered','closed'=>'Closed'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Order No.</th><th>Customer</th><th>Product</th><th>Qty</th><th>Amount</th><th>Outstanding</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><a href="{{ route('orders.show', $order) }}" class="text-decoration-none fw-semibold">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer->company_name }}</td>
                    <td>
                        {{ $order->product->product_name }}
                        @if($order->product->isCustom())
                            <span class="badge bg-warning text-dark ms-1" style="font-size:10px">Custom</span>
                        @endif
                    </td>
                    <td>{{ number_format($order->quantity) }}</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @if($order->outstanding_amount > 0)
                            <span class="text-danger fw-semibold">₹{{ number_format($order->outstanding_amount, 2) }}</span>
                        @else
                            <span class="text-success"><i class="bi bi-check-circle"></i> Paid</span>
                        @endif
                    </td>
                    <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td>{{ $order->order_date->format('d M Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('invoices.show', $order) }}" class="btn btn-outline-secondary" title="Invoice"><i class="bi bi-receipt"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-5">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="p-3 border-top">{{ $orders->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
