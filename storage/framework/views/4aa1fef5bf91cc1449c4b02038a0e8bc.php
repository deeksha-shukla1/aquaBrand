<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice – <?php echo e($order->invoice->invoice_number ?? $order->order_number); ?></title>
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
        <p class="mb-0"><strong><?php echo e($order->invoice->invoice_number); ?></strong></p>
        <p class="text-muted mb-0"><?php echo e($order->invoice->invoice_date->format('d M Y')); ?></p>
    </div>
</div>
<hr>
<div class="row mb-3">
    <div class="col-6">
        <h6 class="text-muted text-uppercase fw-bold" style="font-size:11px">Bill To</h6>
        <strong><?php echo e($order->customer->company_name); ?></strong><br>
        <?php echo e($order->customer->contact_person); ?><br>
        <?php echo e($order->customer->mobile); ?><br>
        <?php echo e($order->customer->address); ?><br>
        <?php if($order->customer->gst_number): ?><strong>GST:</strong> <?php echo e($order->customer->gst_number); ?><?php endif; ?>
    </div>
    <div class="col-6 text-end">
        <h6 class="text-muted text-uppercase fw-bold" style="font-size:11px">Order Details</h6>
        <strong>Order No:</strong> <?php echo e($order->order_number); ?><br>
        <strong>Order Date:</strong> <?php echo e($order->order_date->format('d M Y')); ?><br>
        <?php if($order->delivery_date): ?><strong>Delivery:</strong> <?php echo e($order->delivery_date->format('d M Y')); ?><?php endif; ?>
    </div>
</div>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>#</th><th>Description</th><th>Type</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Amount</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td><?php echo e($order->product->product_name); ?> (<?php echo e($order->product->bottle_capacity); ?>)
                <?php if($order->labelType): ?><br><small class="text-muted">Label: <?php echo e($order->labelType->label_name); ?></small><?php endif; ?>
            </td>
            <td><?php echo e(ucfirst($order->product->product_type)); ?></td>
            <td class="text-end"><?php echo e(number_format($order->quantity)); ?></td>
            <td class="text-end">₹<?php echo e(number_format($order->unit_price, 2)); ?></td>
            <td class="text-end fw-bold">₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
        </tr>
    </tbody>
    <tfoot>
        <tr><th colspan="5" class="text-end">Total</th><th class="text-end">₹<?php echo e(number_format($order->total_amount, 2)); ?></th></tr>
        <tr><td colspan="5" class="text-end text-success">Paid</td><td class="text-end text-success">₹<?php echo e(number_format($order->total_paid, 2)); ?></td></tr>
        <tr class="<?php echo e($order->outstanding_amount > 0 ? 'table-danger' : 'table-success'); ?>">
            <th colspan="5" class="text-end">Outstanding</th>
            <th class="text-end">₹<?php echo e(number_format($order->outstanding_amount, 2)); ?></th>
        </tr>
    </tfoot>
</table>
<p class="text-center text-muted mt-3" style="font-size:12px">Thank you for your business! – AquaBrand</p>
<script>window.onload = function() { window.print(); };</script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/invoices/print.blade.php ENDPATH**/ ?>