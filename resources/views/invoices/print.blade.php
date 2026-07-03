<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice – {{ $order->invoice->invoice_number ?? $order->order_number }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <style>
        body { padding: 30px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="no-print mb-3">
    <button onclick="window.print()" class="btn btn-primary btn-sm">Print</button>
    <button onclick="window.close()" class="btn btn-secondary btn-sm ms-2">Close</button>
</div>

<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h3 class="fw-bold text-primary mb-0">AquaBrand</h3>
        <p class="text-muted mb-0">Bottled Water Manufacturing & Supply</p>
    </div>
    <div class="text-end">
        <h4 class="fw-bold mb-0">INVOICE</h4>
        <p class="mb-0"><strong>{{ $order->invoice->invoice_number }}</strong></p>
        <p class="text-muted mb-0">{{ $order->invoice->invoice_date->format('d M Y') }}</p>
    </div>
</div>
<hr>
<div class="row mb-3">
    <div class="col-6">
        <h6 class="text-muted text-uppercase fw-bold" style="font-size:11px">Bill To</h6>
        <strong>{{ $order->customer->company_name }}</strong><br>
        {{ $order->customer->contact_person }}<br>
        {{ $order->customer->mobile }}<br>
        {{ $order->customer->address }}<br>
        @if($order->customer->gst_number)<strong>GST:</strong> {{ $order->customer->gst_number }}@endif
    </div>
    <div class="col-6 text-end">
        <h6 class="text-muted text-uppercase fw-bold" style="font-size:11px">Order Details</h6>
        <strong>Order No:</strong> {{ $order->order_number }}<br>
        <strong>Order Date:</strong> {{ $order->order_date->format('d M Y') }}<br>
        @if($order->delivery_date)<strong>Delivery:</strong> {{ $order->delivery_date->format('d M Y') }}@endif
    </div>
</div>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>#</th><th>Description</th><th>Type</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Amount</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>{{ $order->product->product_name }} ({{ $order->product->bottle_capacity }})
                @if($order->labelType)<br><small class="text-muted">Label: {{ $order->labelType->label_name }}</small>@endif
            </td>
            <td>{{ ucfirst($order->product->product_type) }}</td>
            <td class="text-end">{{ number_format($order->quantity) }}</td>
            <td class="text-end">₹{{ number_format($order->unit_price, 2) }}</td>
            <td class="text-end fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
        </tr>
    </tbody>
    <tfoot>
        <tr><th colspan="5" class="text-end">Total</th><th class="text-end">₹{{ number_format($order->total_amount, 2) }}</th></tr>
        <tr><td colspan="5" class="text-end text-success">Paid</td><td class="text-end text-success">₹{{ number_format($order->total_paid, 2) }}</td></tr>
        <tr class="{{ $order->outstanding_amount > 0 ? 'table-danger' : 'table-success' }}">
            <th colspan="5" class="text-end">Outstanding</th>
            <th class="text-end">₹{{ number_format($order->outstanding_amount, 2) }}</th>
        </tr>
    </tfoot>
</table>
<p class="text-center text-muted mt-3" style="font-size:12px">Thank you for your business! – AquaBrand</p>
<script>window.onload = function() { window.print(); };</script>
</body>
</html>
