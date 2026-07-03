@extends('layouts.app')
@section('title', 'Outstanding Report')
@section('page-title', 'Outstanding Report')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Outstanding Amount Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('reports.outstanding') }}" method="GET" class="row g-2">
        <div class="col-md-4">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('reports.outstanding') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto">
            <span class="badge bg-danger fs-6">₹{{ number_format($totalOutstanding, 2) }} Outstanding</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Order No.</th><th>Customer</th><th>Order Total</th><th>Paid</th><th>Outstanding</th><th>Status</th><th>Order Date</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><a href="{{ route('orders.show', $order) }}" class="text-decoration-none fw-semibold">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer->company_name }}</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td class="text-success">₹{{ number_format($order->total_paid, 2) }}</td>
                    <td class="fw-bold text-danger">₹{{ number_format($order->outstanding_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td>{{ $order->order_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-success py-4"><i class="bi bi-check-circle-fill me-2"></i>No outstanding payments!</td></tr>
                @endforelse
            </tbody>
            @if($orders->count())
            <tfoot class="table-danger">
                <tr>
                    <th colspan="3">Total Outstanding</th>
                    <th>₹{{ number_format($orders->sum('total_amount'), 2) }}</th>
                    <th class="text-success">₹{{ number_format($orders->sum('total_paid'), 2) }}</th>
                    <th>₹{{ number_format($totalOutstanding, 2) }}</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
