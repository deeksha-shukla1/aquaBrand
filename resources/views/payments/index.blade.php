@extends('layouts.app')
@section('title', 'Payments')
@section('page-title', 'Payment Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Payments</h5><small class="text-muted">Record and manage payments</small></div>
    <a href="{{ route('payments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Payment</a>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('payments.index') }}" method="GET" class="row g-2">
        <div class="col-md-4">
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
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Payment No.</th><th>Customer</th><th>Order No.</th><th>Amount</th><th>Mode</th><th>Date</th><th>Remarks</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td class="fw-semibold">{{ $payment->payment_number }}</td>
                    <td>{{ $payment->customer->company_name }}</td>
                    <td><a href="{{ route('orders.show', $payment->order) }}" class="text-decoration-none">{{ $payment->order->order_number }}</a></td>
                    <td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td>
                    <td><span class="badge bg-info text-dark">{{ $payment->payment_mode_label }}</span></td>
                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                    <td>{{ Str::limit($payment->remarks, 30) ?? '–' }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No payments found.</td></tr>
                @endforelse
            </tbody>
            @if($payments->count())
            <tfoot class="table-light">
                <tr>
                    <th colspan="3">Total</th>
                    <th class="text-success">₹{{ number_format($payments->sum('amount'), 2) }}</th>
                    <th colspan="4"></th>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($payments->hasPages())
    <div class="p-3 border-top">{{ $payments->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
