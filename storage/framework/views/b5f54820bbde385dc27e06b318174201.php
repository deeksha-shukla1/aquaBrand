<?php $__env->startSection('title', 'Order Report'); ?>
<?php $__env->startSection('page-title', 'Order Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Order Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('reports.orders')); ?>" method="GET" class="row g-2">
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <?php $__currentLoopData = ['pending'=>'Pending','in_production'=>'In Production','ready'=>'Ready','delivered'=>'Delivered','closed'=>'Closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php echo e(request('status') == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="from" class="form-control form-control-sm" value="<?php echo e(request('from')); ?>" placeholder="From Date">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" class="form-control form-control-sm" value="<?php echo e(request('to')); ?>" placeholder="To Date">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo e(route('reports.orders')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto d-flex gap-2 align-items-center">
            <span class="badge bg-primary"><?php echo e($orders->count()); ?> Orders</span>
            <span class="badge bg-success">₹<?php echo e(number_format($orders->sum('total_amount'), 2)); ?> Total</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Order No.</th><th>Customer</th><th>Product</th><th>Qty</th><th>Amount</th><th>Status</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><a href="<?php echo e(route('orders.show', $order)); ?>" class="text-decoration-none fw-semibold"><?php echo e($order->order_number); ?></a></td>
                    <td><?php echo e($order->customer->company_name); ?></td>
                    <td><?php echo e($order->product->product_name); ?></td>
                    <td><?php echo e(number_format($order->quantity)); ?></td>
                    <td>₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
                    <td><span class="badge bg-<?php echo e($order->status_badge); ?>"><?php echo e($order->status_label); ?></span></td>
                    <td><?php echo e($order->order_date->format('d M Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($orders->count()): ?>
            <tfoot class="table-light">
                <tr><th colspan="4">Totals</th><th><?php echo e(number_format($orders->sum('quantity'))); ?></th><th>₹<?php echo e(number_format($orders->sum('total_amount'), 2)); ?></th><th colspan="2"></th></tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/reports/orders.blade.php ENDPATH**/ ?>