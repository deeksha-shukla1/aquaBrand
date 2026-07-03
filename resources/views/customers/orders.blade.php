@extends('layouts.app')
@section('title', 'Customer Orders')
@section('page-title', 'Customer Order History')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Orders – {{ $customer->company_name }}</h5>
        <small class="text-muted">{{ $customer->customer_code }}</small>
    </div>
    <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary btn-sm">Back</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Order No.</th><th>Product</th><th>Qty</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><span class="fw-semibold">{{ $order->order_number }}</span></td>
                    <td>{{ $order->product->product_name }}</td>
                    <td>{{ number_format($order->quantity) }}</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td>{{ $order->order_date->format('d M Y') }}</td>
                    <td><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
