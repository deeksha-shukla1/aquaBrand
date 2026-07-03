@extends('layouts.app')
@section('title', 'Payment Report')
@section('page-title', 'Payment Report')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Payment Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('reports.payments') }}" method="GET" class="row g-2">
        <div class="col-md-3">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="mode" class="form-select form-select-sm">
                <option value="">All Modes</option>
                @foreach(['cash'=>'Cash','upi'=>'UPI','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque'] as $val => $label)
                    <option value="{{ $val }}" {{ request('mode') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('reports.payments') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto">
            <span class="badge bg-success fs-6">₹{{ number_format($totalAmount, 2) }} Total</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Payment No.</th><th>Customer</th><th>Order No.</th><th>Amount</th><th>Mode</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $p->payment_number }}</td>
                    <td>{{ $p->customer->company_name }}</td>
                    <td>{{ $p->order->order_number }}</td>
                    <td class="fw-bold text-success">₹{{ number_format($p->amount, 2) }}</td>
                    <td><span class="badge bg-info text-dark">{{ $p->payment_mode_label }}</span></td>
                    <td>{{ $p->payment_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No payments found.</td></tr>
                @endforelse
            </tbody>
            @if($payments->count())
            <tfoot class="table-light">
                <tr><th colspan="4">Total</th><th class="text-success">₹{{ number_format($totalAmount, 2) }}</th><th colspan="2"></th></tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
