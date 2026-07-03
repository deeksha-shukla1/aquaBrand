<?php $__env->startSection('title', 'Customer Report'); ?>
<?php $__env->startSection('page-title', 'Customer Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Customer Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('reports.customers')); ?>" method="GET" class="row g-2">
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">All Types</option>
                <?php $__currentLoopData = ['hotel','restaurant','hospital','school','corporate_office','event_organizer','distributor','other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(request('type') == $t ? 'selected' : ''); ?>><?php echo e(ucwords(str_replace('_',' ',$t))); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active</option>
                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo e(route('reports.customers')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto">
            <span class="badge bg-primary fs-6"><?php echo e($customers->count()); ?> Customers</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Code</th><th>Company</th><th>Contact</th><th>Mobile</th><th>Type</th><th>Orders</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><span class="badge bg-secondary"><?php echo e($customer->customer_code); ?></span></td>
                    <td class="fw-semibold"><?php echo e($customer->company_name); ?></td>
                    <td><?php echo e($customer->contact_person); ?></td>
                    <td><?php echo e($customer->mobile); ?></td>
                    <td><?php echo e($customer->customer_type_label); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo e($customer->orders_count); ?></span></td>
                    <td><span class="badge bg-<?php echo e($customer->status === 'active' ? 'success' : 'secondary'); ?>"><?php echo e(ucfirst($customer->status)); ?></span></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No customers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/reports/customers.blade.php ENDPATH**/ ?>