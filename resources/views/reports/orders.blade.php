@extends('layouts.app')
@section('title', 'Order Report')
@section('page-title', 'Order Report')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Order Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('reports.orders') }}" method="GET" class="row g-2">
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                @foreach(['pending'=>'Pending','in_production'=>'In Production','ready'=>'Ready','delivered'=>'Delivered','closed'=>'Closed'] as $val => $label)
                    <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}" placeholder="From Date">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}" placeholder="To Date">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('reports.orders') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto d-flex gap-2 align-items-center">
            <span class="badge bg-primary">{{ $orders->count() }} Orders</span>
            <span class="badge bg-success">₹{{ number_format($orders->sum('total_amount'), 2) }} Total</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Order No.</th><th>Customer</th><th>Product</th><th>Qty</th><th>Amount</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('orders.show', $order) }}" class="text-decoration-none fw-semibold">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer->company_name }}</td>
                    <td>{{ $order->product->product_name }}</td>
                    <td>{{ number_format($order->quantity) }}</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td>{{ $order->order_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No orders found.</td></tr>
                @endforelse
            </tbody>
            @if($orders->count())
            <tfoot class="table-light">
                <tr><th colspan="4">Totals</th><th>{{ number_format($orders->sum('quantity')) }}</th><th>₹{{ number_format($orders->sum('total_amount'), 2) }}</th><th colspan="2"></th></tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
