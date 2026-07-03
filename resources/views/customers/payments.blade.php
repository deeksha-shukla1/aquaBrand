@extends('layouts.app')
@section('title', 'Customer Payments')
@section('page-title', 'Customer Payment History')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Payments – {{ $customer->company_name }}</h5>
        <small class="text-muted">{{ $customer->customer_code }}</small>
    </div>
    <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary btn-sm">Back</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Payment No.</th><th>Order No.</th><th>Amount</th><th>Mode</th><th>Date</th><th>Remarks</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td><span class="fw-semibold">{{ $payment->payment_number }}</span></td>
                    <td>{{ $payment->order->order_number }}</td>
                    <td>₹{{ number_format($payment->amount, 2) }}</td>
                    <td><span class="badge bg-info text-dark">{{ $payment->payment_mode_label }}</span></td>
                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                    <td>{{ $payment->remarks ?? '–' }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No payments found.</td></tr>
                @endforelse
            </tbody>
            @if($payments->count())
            <tfoot class="table-light">
                <tr>
                    <th colspan="2">Total</th>
                    <th>₹{{ number_format($payments->sum('amount'), 2) }}</th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
