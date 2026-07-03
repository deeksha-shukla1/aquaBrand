<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 13px; color: #222; }
    .header { display: flex; justify-content: space-between; margin-bottom: 20px; }
    h2 { color: #0d6efd; margin: 0; }
    .table { width: 100%; border-collapse: collapse; margin: 16px 0; }
    .table th, .table td { border: 1px solid #dee2e6; padding: 8px 10px; }
    .table thead th { background: #052c65; color: #fff; }
    .table tfoot th, .table tfoot td { background: #f8f9fa; font-weight: bold; }
    .text-end { text-align: right; }
    .badge { background: #0d6efd; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
    .footer { text-align: center; color: #888; font-size: 11px; margin-top: 30px; }
    hr { border: none; border-top: 1px solid #dee2e6; margin: 12px 0; }
</style>
</head>
<body>
<div class="header">
    <div>
        <h2>AquaBrand</h2>
        <p style="margin:4px 0; color:#666;">Bottled Water Manufacturing & Supply</p>
    </div>
    <div style="text-align:right">
        <h3 style="margin:0">INVOICE</h3>
        <p style="margin:4px 0"><strong>{{ $order->invoice->invoice_number }}</strong></p>
        <p style="margin:0; color:#666">Date: {{ $order->invoice->invoice_date->format('d M Y') }}</p>
    </div>
</div>
<hr>
<table width="100%" style="margin-bottom:16px; border-collapse:collapse">
    <tr>
        <td width="50%" style="vertical-align:top; padding:0 12px 0 0">
            <strong style="color:#666; font-size:10px; text-transform:uppercase; letter-spacing:1px">Bill To</strong><br>
            <strong style="font-size:15px">{{ $order->customer->company_name }}</strong><br>
            {{ $order->customer->contact_person }}<br>
            {{ $order->customer->mobile }}<br>
            @if($order->customer->email){{ $order->customer->email }}<br>@endif
            {{ $order->customer->address }}<br>
            @if($order->customer->gst_number)<strong>GST:</strong> {{ $order->customer->gst_number }}@endif
        </td>
        <td width="50%" style="vertical-align:top; text-align:right">
            <strong style="color:#666; font-size:10px; text-transform:uppercase; letter-spacing:1px">Order Details</strong><br>
            <strong>Order No:</strong> {{ $order->order_number }}<br>
            <strong>Order Date:</strong> {{ $order->order_date->format('d M Y') }}<br>
            @if($order->delivery_date)<strong>Delivery Date:</strong> {{ $order->delivery_date->format('d M Y') }}<br>@endif
            <span class="badge">{{ $order->status_label }}</span>
        </td>
    </tr>
</table>

<table class="table">
    <thead>
        <tr>
            <th>#</th><th>Description</th><th>Type</th>
            <th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Amount</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>{{ $order->product->product_name }} ({{ $order->product->bottle_capacity }})
                @if($order->labelType)<br><small>Label: {{ $order->labelType->label_name }}</small>@endif
            </td>
            <td>{{ ucfirst($order->product->product_type) }}</td>
            <td class="text-end">{{ number_format($order->quantity) }}</td>
            <td class="text-end">₹{{ number_format($order->unit_price, 2) }}</td>
            <td class="text-end"><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
        </tr>
    </tbody>
    <tfoot>
        <tr><th colspan="5" class="text-end">Total Amount</th><th class="text-end">₹{{ number_format($order->total_amount, 2) }}</th></tr>
        <tr><td colspan="5" class="text-end">Total Paid</td><td class="text-end" style="color:green">₹{{ number_format($order->total_paid, 2) }}</td></tr>
        <tr><th colspan="5" class="text-end">Balance Outstanding</th><th class="text-end" style="color:{{ $order->outstanding_amount > 0 ? 'red' : 'green' }}">₹{{ number_format($order->outstanding_amount, 2) }}</th></tr>
    </tfoot>
</table>

@if($order->payments->count())
<p><strong>Payment History</strong></p>
<table class="table">
    <thead><tr><th>Payment No.</th><th>Date</th><th>Mode</th><th class="text-end">Amount</th></tr></thead>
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

<div class="footer">Thank you for your business! – AquaBrand Order Management System</div>
</body>
</html>
