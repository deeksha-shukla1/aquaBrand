<?php $__env->startSection('title', 'Invoices'); ?>
<?php $__env->startSection('page-title', 'Invoice Management'); ?>

<?php $__env->startSection('content'); ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-semibold"><?php echo e($invoice->invoice_number); ?></td>
                    <td><a href="<?php echo e(route('orders.show', $invoice->order)); ?>" class="text-decoration-none"><?php echo e($invoice->order->order_number); ?></a></td>
                    <td><?php echo e($invoice->customer->company_name); ?></td>
                    <td class="fw-bold">₹<?php echo e(number_format($invoice->total_amount, 2)); ?></td>
                    <td><?php echo e($invoice->invoice_date->format('d M Y')); ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('invoices.show', $invoice->order)); ?>" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('invoices.pdf', $invoice->order)); ?>" class="btn btn-outline-primary"><i class="bi bi-download"></i></a>
                            <a href="<?php echo e(route('invoices.print', $invoice->order)); ?>" class="btn btn-outline-secondary" target="_blank"><i class="bi bi-printer"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-5">No invoices found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($invoices->hasPages()): ?>
    <div class="p-3 border-top"><?php echo e($invoices->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/invoices/index.blade.php ENDPATH**/ ?>