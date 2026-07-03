<?php $__env->startSection('title', 'Outstanding Report'); ?>
<?php $__env->startSection('page-title', 'Outstanding Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Outstanding Amount Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('reports.outstanding')); ?>" method="GET" class="row g-2">
        <div class="col-md-4">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php echo e(request('customer_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->company_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo e(route('reports.outstanding')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto">
            <span class="badge bg-danger fs-6">₹<?php echo e(number_format($totalOutstanding, 2)); ?> Outstanding</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Order No.</th><th>Customer</th><th>Order Total</th><th>Paid</th><th>Outstanding</th><th>Status</th><th>Order Date</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><a href="<?php echo e(route('orders.show', $order)); ?>" class="text-decoration-none fw-semibold"><?php echo e($order->order_number); ?></a></td>
                    <td><?php echo e($order->customer->company_name); ?></td>
                    <td>₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
                    <td class="text-success">₹<?php echo e(number_format($order->total_paid, 2)); ?></td>
                    <td class="fw-bold text-danger">₹<?php echo e(number_format($order->outstanding_amount, 2)); ?></td>
                    <td><span class="badge bg-<?php echo e($order->status_badge); ?>"><?php echo e($order->status_label); ?></span></td>
                    <td><?php echo e($order->order_date->format('d M Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-success py-4"><i class="bi bi-check-circle-fill me-2"></i>No outstanding payments!</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($orders->count()): ?>
            <tfoot class="table-danger">
                <tr>
                    <th colspan="3">Total Outstanding</th>
                    <th>₹<?php echo e(number_format($orders->sum('total_amount'), 2)); ?></th>
                    <th class="text-success">₹<?php echo e(number_format($orders->sum('total_paid'), 2)); ?></th>
                    <th>₹<?php echo e(number_format($totalOutstanding, 2)); ?></th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/reports/outstanding.blade.php ENDPATH**/ ?>