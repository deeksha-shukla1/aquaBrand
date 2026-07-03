<?php $__env->startSection('title', 'Customer Payments'); ?>
<?php $__env->startSection('page-title', 'Customer Payment History'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Payments – <?php echo e($customer->company_name); ?></h5>
        <small class="text-muted"><?php echo e($customer->customer_code); ?></small>
    </div>
    <a href="<?php echo e(route('customers.show', $customer)); ?>" class="btn btn-secondary btn-sm">Back</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Payment No.</th><th>Order No.</th><th>Amount</th><th>Mode</th><th>Date</th><th>Remarks</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="fw-semibold"><?php echo e($payment->payment_number); ?></span></td>
                    <td><?php echo e($payment->order->order_number); ?></td>
                    <td>₹<?php echo e(number_format($payment->amount, 2)); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo e($payment->payment_mode_label); ?></span></td>
                    <td><?php echo e($payment->payment_date->format('d M Y')); ?></td>
                    <td><?php echo e($payment->remarks ?? '–'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No payments found.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($payments->count()): ?>
            <tfoot class="table-light">
                <tr>
                    <th colspan="2">Total</th>
                    <th>₹<?php echo e(number_format($payments->sum('amount'), 2)); ?></th>
                    <th colspan="3"></th>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/customers/payments.blade.php ENDPATH**/ ?>