<?php $__env->startSection('title', 'Payment Details'); ?>
<?php $__env->startSection('page-title', 'Payment Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold"><?php echo e($payment->payment_number); ?></h5>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('payments.edit', $payment)); ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>
<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <table class="table table-borderless table-sm mb-0">
        <tr><th width="40%">Payment No.</th><td class="fw-bold"><?php echo e($payment->payment_number); ?></td></tr>
        <tr><th>Payment Date</th><td><?php echo e($payment->payment_date->format('d M Y')); ?></td></tr>
        <tr><th>Customer</th><td><?php echo e($payment->customer->company_name); ?></td></tr>
        <tr><th>Order No.</th><td><a href="<?php echo e(route('orders.show', $payment->order)); ?>"><?php echo e($payment->order->order_number); ?></a></td></tr>
        <tr><th>Amount</th><td class="fs-5 fw-bold text-success">₹<?php echo e(number_format($payment->amount, 2)); ?></td></tr>
        <tr><th>Payment Mode</th><td><span class="badge bg-info text-dark"><?php echo e($payment->payment_mode_label); ?></span></td></tr>
        <tr><th>Remarks</th><td><?php echo e($payment->remarks ?? '–'); ?></td></tr>
    </table>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/payments/show.blade.php ENDPATH**/ ?>