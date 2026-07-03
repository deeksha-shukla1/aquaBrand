<?php $__env->startSection('title', 'Customer Details'); ?>
<?php $__env->startSection('page-title', 'Customer Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold"><?php echo e($customer->company_name); ?></h5>
    <div class="d-flex gap-2">
        <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-secondary btn-sm">Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="table-card p-4">
            <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-person-circle me-2"></i>Customer Information</h6>
            <table class="table table-borderless table-sm mb-0">
                <tr><th width="40%">Customer Code</th><td><span class="badge bg-secondary"><?php echo e($customer->customer_code); ?></span></td></tr>
                <tr><th>Company Name</th><td><?php echo e($customer->company_name); ?></td></tr>
                <tr><th>Contact Person</th><td><?php echo e($customer->contact_person); ?></td></tr>
                <tr><th>Mobile</th><td><?php echo e($customer->mobile); ?></td></tr>
                <tr><th>Email</th><td><?php echo e($customer->email ?? '–'); ?></td></tr>
                <tr><th>GST Number</th><td><?php echo e($customer->gst_number ?? '–'); ?></td></tr>
                <tr><th>Type</th><td><?php echo e($customer->customer_type_label); ?></td></tr>
                <tr><th>Status</th><td><span class="badge bg-<?php echo e($customer->status === 'active' ? 'success' : 'secondary'); ?>"><?php echo e(ucfirst($customer->status)); ?></span></td></tr>
                <tr><th>Address</th><td><?php echo e($customer->address); ?></td></tr>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-card p-4 mb-3">
            <h6 class="fw-bold mb-3 text-success"><i class="bi bi-graph-up me-2"></i>Summary</h6>
            <div class="row text-center">
                <div class="col-4">
                    <div class="fs-4 fw-bold text-primary"><?php echo e($customer->orders->count()); ?></div>
                    <small class="text-muted">Total Orders</small>
                </div>
                <div class="col-4">
                    <div class="fs-4 fw-bold text-success">₹<?php echo e(number_format($customer->payments->sum('amount'), 0)); ?></div>
                    <small class="text-muted">Payments</small>
                </div>
                <div class="col-4">
                    <div class="fs-4 fw-bold text-danger">
                        ₹<?php echo e(number_format($customer->orders->sum('total_amount') - $customer->payments->sum('amount'), 0)); ?>

                    </div>
                    <small class="text-muted">Outstanding</small>
                </div>
            </div>
        </div>
        <div class="d-grid gap-2">
            <a href="<?php echo e(route('customers.orders', $customer)); ?>" class="btn btn-outline-primary">
                <i class="bi bi-cart3 me-2"></i>View Order History
            </a>
            <a href="<?php echo e(route('customers.payments', $customer)); ?>" class="btn btn-outline-success">
                <i class="bi bi-cash-coin me-2"></i>View Payment History
            </a>
            <a href="<?php echo e(route('orders.create')); ?>?customer_id=<?php echo e($customer->id); ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Create New Order
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/customers/show.blade.php ENDPATH**/ ?>