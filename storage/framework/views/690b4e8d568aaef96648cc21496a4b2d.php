<?php $__env->startSection('title', 'Invoice'); ?>
<?php $__env->startSection('page-title', 'Invoice'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">Invoice – <?php echo e($order->invoice->invoice_number); ?></h5>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('invoices.pdf', $order)); ?>" class="btn btn-primary btn-sm"><i class="bi bi-download me-1"></i>Download PDF</a>
        <a href="<?php echo e(route('invoices.print', $order)); ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer me-1"></i>Print</a>
        <a href="<?php echo e(route('invoices.index')); ?>" class="btn btn-secondary btn-sm">Back</a>
    </div>
</div>

<div class="table-card p-5" style="max-width:800px; margin:0 auto">
    
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0"><i class="bi bi-droplet-fill me-2"></i>AquaBrand</h3>
            <p class="text-muted mb-0" style="font-size:13px">Bottled Water Manufacturing & Supply</p>
        </div>
        <div class="text-end">
            <h4 class="fw-bold mb-1">INVOICE</h4>
            <p class="mb-0"><strong><?php echo e($order->invoice->invoice_number); ?></strong></p>
            <p class="text-muted mb-0" style="font-size:13px">Date: <?php echo e($order->invoice->invoice_date->format('d M Y')); ?></p>
        </div>
    </div>
    <hr>

    
    <div class="row mb-4">
        <div class="col-6">
            <h6 class="fw-bold text-muted text-uppercase" style="font-size:11px; letter-spacing:1px">Bill To</h6>
            <h5 class="fw-bold mb-1"><?php echo e($order->customer->company_name); ?></h5>
            <p class="mb-0"><?php echo e($order->customer->contact_person); ?></p>
            <p class="mb-0 text-muted"><?php echo e($order->customer->mobile); ?></p>
            <?php if($order->customer->email): ?><p class="mb-0 text-muted"><?php echo e($order->customer->email); ?></p><?php endif; ?>
            <p class="mb-0 text-muted" style="font-size:13px"><?php echo e($order->customer->address); ?></p>
            <?php if($order->customer->gst_number): ?><p class="mb-0"><strong>GST:</strong> <?php echo e($order->customer->gst_number); ?></p><?php endif; ?>
        </div>
        <div class="col-6 text-end">
            <h6 class="fw-bold text-muted text-uppercase" style="font-size:11px; letter-spacing:1px">Order Details</h6>
            <p class="mb-1"><strong>Order No:</strong> <?php echo e($order->order_number); ?></p>
            <p class="mb-1"><strong>Order Date:</strong> <?php echo e($order->order_date->format('d M Y')); ?></p>
            <?php if($order->delivery_date): ?><p class="mb-1"><strong>Delivery Date:</strong> <?php echo e($order->delivery_date->format('d M Y')); ?></p><?php endif; ?>
            <span class="badge bg-<?php echo e($order->status_badge); ?> mt-1"><?php echo e($order->status_label); ?></span>
        </div>
    </div>

    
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
                    <?php echo e($order->product->product_name); ?> (<?php echo e($order->product->bottle_capacity); ?>)
                    <?php if($order->labelType): ?><br><small class="text-muted">Label: <?php echo e($order->labelType->label_name); ?></small><?php endif; ?>
                </td>
                <td><?php echo e(ucfirst($order->product->product_type)); ?></td>
                <td class="text-end"><?php echo e(number_format($order->quantity)); ?></td>
                <td class="text-end">₹<?php echo e(number_format($order->unit_price, 2)); ?></td>
                <td class="text-end fw-bold">₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end">Total Amount</th>
                <th class="text-end fs-5">₹<?php echo e(number_format($order->total_amount, 2)); ?></th>
            </tr>
            <tr>
                <td colspan="5" class="text-end text-muted">Total Paid</td>
                <td class="text-end text-success fw-bold">₹<?php echo e(number_format($order->total_paid, 2)); ?></td>
            </tr>
            <tr class="<?php echo e($order->outstanding_amount > 0 ? 'table-danger' : 'table-success'); ?>">
                <th colspan="5" class="text-end">Balance Outstanding</th>
                <th class="text-end">₹<?php echo e(number_format($order->outstanding_amount, 2)); ?></th>
            </tr>
        </tfoot>
    </table>

    
    <?php if($order->payments->count()): ?>
    <h6 class="fw-bold mb-2">Payment History</h6>
    <table class="table table-sm table-bordered mb-4">
        <thead class="table-light"><tr><th>Payment No.</th><th>Date</th><th>Mode</th><th class="text-end">Amount</th></tr></thead>
        <tbody>
            <?php $__currentLoopData = $order->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($p->payment_number); ?></td>
                <td><?php echo e($p->payment_date->format('d M Y')); ?></td>
                <td><?php echo e($p->payment_mode_label); ?></td>
                <td class="text-end">₹<?php echo e(number_format($p->amount, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php endif; ?>

    <div class="text-center text-muted mt-4" style="font-size:12px">
        <p>Thank you for your business! – AquaBrand Order Management System</p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/invoices/show.blade.php ENDPATH**/ ?>