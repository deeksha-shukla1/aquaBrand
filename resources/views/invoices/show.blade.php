@extends('layouts.app')
@section('title', 'Invoice')
@section('page-title', 'Invoice')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">Invoice – {{ $order->invoice->invoice_number }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('invoices.pdf', $order) }}" class="btn btn-primary btn-sm"><i class="bi bi-download me-1"></i>Download PDF</a>
        <a href="{{ route('invoices.print', $order) }}" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer me-1"></i>Print</a>
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>
</div>

<div class="table-card p-5" style="max-width:800px; margin:0 auto">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0"><i class="bi bi-droplet-fill me-2"></i>AquaBrand</h3>
            <p class="text-muted mb-0" style="font-size:13px">Bottled Water Manufacturing & Supply</p>
        </div>
        <div class="text-end">
            <h4 class="fw-bold mb-1">INVOICE</h4>
            <p class="mb-0"><strong>{{ $order->invoice->invoice_number }}</strong></p>
            <p class="text-muted mb-0" style="font-size:13px">Date: {{ $order->invoice->invoice_date->format('d M Y') }}</p>
        </div>
    </div>
    <hr>

    {{-- Bill To --}}
    <div class="row mb-4">
        <div class="col-6">
            <h6 class="fw-bold text-muted text-uppercase" style="font-size:11px; letter-spacing:1px">Bill To</h6>
            <h5 class="fw-bold mb-1">{{ $order->customer->company_name }}</h5>
            <p class="mb-0">{{ $order->customer->contact_person }}</p>
            <p class="mb-0 text-muted">{{ $order->customer->mobile }}</p>
            @if($order->customer->email)<p class="mb-0 text-muted">{{ $order->customer->email }}</p>@endif
            <p class="mb-0 text-muted" style="font-size:13px">{{ $order->customer->address }}</p>
            @if($order->customer->gst_number)<p class="mb-0"><strong>GST:</strong> {{ $order->customer->gst_number }}</p>@endif
        </div>
        <div class="col-6 text-end">
            <h6 class="fw-bold text-muted text-uppercase" style="font-size:11px; letter-spacing:1px">Order Details</h6>
            <p class="mb-1"><strong>Order No:</strong> {{ $order->order_number }}</p>
            <p class="mb-1"><strong>Order Date:</strong> {{ $order->order_date->format('d M Y') }}</p>
            @if($order->delivery_date)<p class="mb-1"><strong>Delivery Date:</strong> {{ $order->delivery_date->format('d M Y') }}</p>@endif
            <span class="badge bg-{{ $order->status_badge }} mt-1">{{ $order->status_label }}</span>
        </div>
    </div>

    {{-- Items Table --}}
    <table class="table table-bordered mb-4">
        <thead class="table-dark">
            <tr>
                <th>#</th><th>Description</th><th>Type</th><th class="text-end">Qty</th>
                <th class="text-end">Unit Price</th><th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    {{ $order->product->product_name }} ({{ $order->product->bottle_capacity }})
                    @if($order->labelType)<br><small class="text-muted">Label: {{ $order->labelType->label_name }}</small>@endif
                </td>
                <td>{{ ucfirst($order->product->product_type) }}</td>
                <td class="text-end">{{ number_format($order->quantity) }}</td>
                <td class="text-end">₹{{ number_format($order->unit_price, 2) }}</td>
                <td class="text-end fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end">Total Amount</th>
                <th class="text-end fs-5">₹{{ number_format($order->total_amount, 2) }}</th>
            </tr>
            <tr>
                <td colspan="5" class="text-end text-muted">Total Paid</td>
                <td class="text-end text-success fw-bold">₹{{ number_format($order->total_paid, 2) }}</td>
            </tr>
            <tr class="{{ $order->outstanding_amount > 0 ? 'table-danger' : 'table-success' }}">
                <th colspan="5" class="text-end">Balance Outstanding</th>
                <th class="text-end">₹{{ number_format($order->outstanding_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    {{-- Payment History --}}
    @if($order->payments->count())
    <h6 class="fw-bold mb-2">Payment History</h6>
    <table class="table table-sm table-bordered mb-4">
        <thead class="table-light"><tr><th>Payment No.</th><th>Date</th><th>Mode</th><th class="text-end">Amount</th></tr></thead>
        <tbody>
            @foreach($order->payments as $p)
            <tr>
                <td>{{ $p->payment_number }}</td>
                <td>{{ $p->payment_date->format('d M Y') }}</td>
                <td>{{ $p->payment_mode_label }}</td>
                <td class="text-end">₹{{ number_format($p->amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="text-center text-muted mt-4" style="font-size:12px">
        <p>Thank you for your business! – AquaBrand Order Management System</p>
    </div>
</div>
@endsection
