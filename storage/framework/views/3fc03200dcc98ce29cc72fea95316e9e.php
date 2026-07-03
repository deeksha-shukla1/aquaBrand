<?php $__env->startSection('title', 'Orders'); ?>
<?php $__env->startSection('page-title', 'Order Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Orders</h5><small class="text-muted">Manage all orders</small></div>
    <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Create Order</a>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('orders.index')); ?>" method="GET" class="row g-2">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control form-select-sm" placeholder="Search order number..." value="<?php echo e(request('search')); ?>">
        </div>
        <div class="col-md-3">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php echo e(request('customer_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->company_name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <?php $__currentLoopData = ['pending'=>'Pending','in_production'=>'In Production','ready'=>'Ready','delivered'=>'Delivered','closed'=>'Closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($val); ?>" <?php echo e(request('status') == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Order No.</th><th>Customer</th><th>Product</th><th>Qty</th><th>Amount</th><th>Outstanding</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><a href="<?php echo e(route('orders.show', $order)); ?>" class="text-decoration-none fw-semibold"><?php echo e($order->order_number); ?></a></td>
                    <td><?php echo e($order->customer->company_name); ?></td>
                    <td>
                        <?php echo e($order->product->product_name); ?>

                        <?php if($order->product->isCustom()): ?>
                            <span class="badge bg-warning text-dark ms-1" style="font-size:10px">Custom</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e(number_format($order->quantity)); ?></td>
                    <td>₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
                    <td>
                        <?php if($order->outstanding_amount > 0): ?>
                            <span class="text-danger fw-semibold">₹<?php echo e(number_format($order->outstanding_amount, 2)); ?></span>
                        <?php else: ?>
                            <span class="text-success"><i class="bi bi-check-circle"></i> Paid</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-<?php echo e($order->status_badge); ?>"><?php echo e($order->status_label); ?></span></td>
                    <td><?php echo e($order->order_date->format('d M Y')); ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('orders.edit', $order)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <a href="<?php echo e(route('invoices.show', $order)); ?>" class="btn btn-outline-secondary" title="Invoice"><i class="bi bi-receipt"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="text-center text-muted py-5">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($orders->hasPages()): ?>
    <div class="p-3 border-top"><?php echo e($orders->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/orders/index.blade.php ENDPATH**/ ?>