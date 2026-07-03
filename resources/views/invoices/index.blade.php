@extends('layouts.app')
@section('title', 'Invoices')
@section('page-title', 'Invoice Management')

@section('content')
<div class="page-header">
    <h5 class="mb-0 fw-bold">Invoices</h5>
    <small class="text-muted">All generated invoices</small>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Invoice No.</th><th>Order No.</th><th>Customer</th><th>Amount</th><th>Invoice Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td class="fw-semibold">{{ $invoice->invoice_number }}</td>
                    <td><a href="{{ route('orders.show', $invoice->order) }}" class="text-decoration-none">{{ $invoice->order->order_number }}</a></td>
                    <td>{{ $invoice->customer->company_name }}</td>
                    <td class="fw-bold">₹{{ number_format($invoice->total_amount, 2) }}</td>
                    <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('invoices.show', $invoice->order) }}" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('invoices.pdf', $invoice->order) }}" class="btn btn-outline-primary"><i class="bi bi-download"></i></a>
                            <a href="{{ route('invoices.print', $invoice->order) }}" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="p-3 border-top">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
