<?php $__env->startSection('title', 'Customer Orders'); ?>
<?php $__env->startSection('page-title', 'Customer Order History'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold">Orders – <?php echo e($customer->company_name); ?></h5>
        <small class="text-muted"><?php echo e($customer->customer_code); ?></small>
    </div>
    <a href="<?php echo e(route('customers.show', $customer)); ?>" class="btn btn-secondary btn-sm">Back</a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Order No.</th><th>Product</th><th>Qty</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="fw-semibold"><?php echo e($order->order_number); ?></span></td>
                    <td><?php echo e($order->product->product_name); ?></td>
                    <td><?php echo e(number_format($order->quantity)); ?></td>
                    <td>₹<?php echo e(number_format($order->total_amount, 2)); ?></td>
                    <td><span class="badge bg-<?php echo e($order->status_badge); ?>"><?php echo e($order->status_label); ?></span></td>
                    <td><?php echo e($order->order_date->format('d M Y')); ?></td>
                    <td><a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/customers/orders.blade.php ENDPATH**/ ?>