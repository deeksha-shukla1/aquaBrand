<?php $__env->startSection('title', 'Order Details'); ?>
<?php $__env->startSection('page-title', 'Order Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold"><?php echo e($order->order_number); ?></h5>
        <span class="badge bg-<?php echo e($order->status_badge); ?> mt-1"><?php echo e($order->status_label); ?></span>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        
        <form action="<?php echo e(route('orders.update-status', $order)); ?>" method="POST" class="d-flex gap-2">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <select name="status" class="form-select form-select-sm" style="width:160px">
                <?php $__currentLoopData = ['pending'=>'Pending','in_production'=>'In Production','ready'=>'Ready','delivered'=>'Delivered','closed'=>'Closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php echo e($order->status == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-sm btn-primary">Update Status</button>
        </form>
        <a href="<?php echo e(route('invoices.show', $order)); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-receipt me-1"></i>Invoice</a>
        <a href="<?php echo e(route('payments.create')); ?>?order_id=<?php echo e($order->id); ?>" class="btn btn-sm btn-success"><i class="bi bi-cash-coin me-1"></i>Add Payment</a>
        <a href="<?php echo e(route('orders.edit', $order)); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="table-card p-4 mb-3">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-cart3 me-2"></i>Order Information</h6>
            <div class="row">
                <div class="col-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><th width="45%">Order No.</th><td><?php echo e($order->order_number); ?></td></tr>
                        <tr><th>Order Date</th><td><?php echo e($order->order_date->format('d M Y')); ?></td></tr>
                        <tr><th>Delivery Date</th><td><?php echo e($order->delivery_date ? $order->delivery_date->format('d M Y') : '–'); ?></td></tr>
                        <tr><th>Customer</th><td><?php echo e($order->customer->company_name); ?></td></tr>
                        <tr><th>Contact</th><td><?php echo e($order->customer->mobile); ?></td></tr>
                    </table>
                </div>
                <div class="col-6">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><th width="45%">Product</th><td><?php echo e($order->product->product_name); ?></td></tr>
                        <tr><th>Type</th><td><?php echo e(ucfirst($order->product->product_type)); ?></td></tr>
                        <tr><th>Capacity</th><td><?php echo e($order->product->bottle_capacity); ?></td></tr>
                        <tr><th>Quantity</th><td><?php echo e(number_format($order->quantity)); ?></td></tr>
                        <tr><th>Unit Price</th><td>₹<?php echo e(number_format($order->unit_price, 2)); ?></td></tr>
                    </table>
                </div>
            </div>
            <?php if($order->notes): ?>
            <div class="mt-2 p-2 bg-light rounded">
                <small class="text-muted">Notes:</small><br><?php echo e($order->notes); ?>

            </div>
            <?php endif; ?>
        </div>

        <?php if($order->product->isCustom()): ?>
        <div class="table-card p-4 mb-3">
            <h6 class="fw-bold text-warning mb-3"><i class="bi bi-image me-2"></i>Custom Order Details</h6>
            <table class="table table-borderless table-sm mb-0">
                <tr><th width="35%">Label Type</th><td><?php echo e($order->labelType->label_name ?? '–'); ?></td></tr>
                <tr><th>Design Name</th><td><?php echo e($order->labelDesign->design_name ?? '–'); ?></td></tr>
                <tr><th>Design Version</th><td><?php echo e($order->labelDesign ? $order->labelDesign->design_version : '–'); ?></td></tr>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-5">
        
        <div class="table-card p-4 mb-3">
            <h6 class="fw-bold text-success mb-3"><i class="bi bi-currency-rupee me-2"></i>Financial Summary</h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Order Total</span>
                <span class="fw-bold">₹<?php echo e(number_format($order->total_amount, 2)); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Total Paid</span>
                <span class="fw-bold text-success">₹<?php echo e(number_format($order->total_paid, 2)); ?></span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <span class="fw-bold">Outstanding</span>
                <span class="fw-bold <?php echo e($order->outstanding_amount > 0 ? 'text-danger' : 'text-success'); ?>">
                    ₹<?php echo e(number_format($order->outstanding_amount, 2)); ?>

                </span>
            </div>
            <?php if($order->invoice): ?>
            <div class="mt-3 d-grid gap-2">
                <a href="<?php echo e(route('invoices.pdf', $order)); ?>" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-download me-1"></i>Download Invoice PDF
                </a>
                <a href="<?php echo e(route('invoices.print', $order)); ?>" class="btn btn-outline-secondary btn-sm" target="_blank">
                    <i class="bi bi-printer me-1"></i>Print Invoice
                </a>
            </div>
            <?php endif; ?>
        </div>

        
        <div class="table-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Payment History</h6>
                <a href="<?php echo e(route('payments.create')); ?>?order_id=<?php echo e($order->id); ?>" class="btn btn-sm btn-success">
                    <i class="bi bi-plus"></i> Add
                </a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $order->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                <div>
                    <div class="fw-semibold small"><?php echo e($payment->payment_number); ?></div>
                    <div class="text-muted" style="font-size:11px"><?php echo e($payment->payment_date->format('d M Y')); ?> · <?php echo e($payment->payment_mode_label); ?></div>
                </div>
                <div class="fw-bold text-success">₹<?php echo e(number_format($payment->amount, 2)); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted text-center py-3 mb-0">No payments yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/orders/show.blade.php ENDPATH**/ ?>