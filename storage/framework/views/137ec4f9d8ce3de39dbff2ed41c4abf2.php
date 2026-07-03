<?php $__env->startSection('title', 'Payments'); ?>
<?php $__env->startSection('page-title', 'Payment Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Payments</h5><small class="text-muted">Record and manage payments</small></div>
    <a href="<?php echo e(route('payments.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Payment</a>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('payments.index')); ?>" method="GET" class="row g-2">
        <div class="col-md-4">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php echo e(request('customer_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->company_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="mode" class="form-select form-select-sm">
                <option value="">All Modes</option>
                <?php $__currentLoopData = ['cash'=>'Cash','upi'=>'UPI','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php echo e(request('mode') == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Payment No.</th><th>Customer</th><th>Order No.</th><th>Amount</th><th>Mode</th><th>Date</th><th>Remarks</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-semibold"><?php echo e($payment->payment_number); ?></td>
                    <td><?php echo e($payment->customer->company_name); ?></td>
                    <td><a href="<?php echo e(route('orders.show', $payment->order)); ?>" class="text-decoration-none"><?php echo e($payment->order->order_number); ?></a></td>
                    <td class="fw-bold text-success">₹<?php echo e(number_format($payment->amount, 2)); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo e($payment->payment_mode_label); ?></span></td>
                    <td><?php echo e($payment->payment_date->format('d M Y')); ?></td>
                    <td><?php echo e(Str::limit($payment->remarks, 30) ?? '–'); ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('payments.show', $payment)); ?>" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('payments.edit', $payment)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-5">No payments found.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($payments->count()): ?>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3">Total</th>
                    <th class="text-success">₹<?php echo e(number_format($payments->sum('amount'), 2)); ?></th>
                    <th colspan="4"></th>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
    <?php if($payments->hasPages()): ?>
    <div class="p-3 border-top"><?php echo e($payments->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/payments/index.blade.php ENDPATH**/ ?>