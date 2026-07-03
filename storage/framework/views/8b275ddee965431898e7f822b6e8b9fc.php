<?php $__env->startSection('title', 'Customers'); ?>
<?php $__env->startSection('page-title', 'Customer Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h5 class="mb-0 fw-bold">Customers</h5>
        <small class="text-muted">Manage all customers</small>
    </div>
    <a href="<?php echo e(route('customers.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add Customer
    </a>
</div>


<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('customers.index')); ?>" method="GET" class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, code, contact..." value="<?php echo e(request('search')); ?>">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">All Types</option>
                <?php $__currentLoopData = ['hotel','restaurant','hospital','school','corporate_office','event_organizer','distributor','other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($type); ?>" <?php echo e(request('type') == $type ? 'selected' : ''); ?>><?php echo e(ucwords(str_replace('_',' ',$type))); ?></option>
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
        <div class="col-md-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th><th>Company</th><th>Contact Person</th><th>Mobile</th>
                    <th>Type</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><span class="badge bg-secondary"><?php echo e($customer->customer_code); ?></span></td>
                    <td class="fw-semibold"><?php echo e($customer->company_name); ?></td>
                    <td><?php echo e($customer->contact_person); ?></td>
                    <td><?php echo e($customer->mobile); ?></td>
                    <td><?php echo e($customer->customer_type_label); ?></td>
                    <td>
                        <span class="badge bg-<?php echo e($customer->status === 'active' ? 'success' : 'secondary'); ?>">
                            <?php echo e(ucfirst($customer->status)); ?>

                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('customers.show', $customer)); ?>" class="btn btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('customers.edit', $customer)); ?>" class="btn btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?php echo e(route('customers.orders', $customer)); ?>" class="btn btn-outline-primary" title="Orders"><i class="bi bi-cart3"></i></a>
                            <a href="<?php echo e(route('customers.payments', $customer)); ?>" class="btn btn-outline-success" title="Payments"><i class="bi bi-cash"></i></a>
                            <form action="<?php echo e(route('customers.destroy', $customer)); ?>" method="POST" onsubmit="return confirm('Delete this customer?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">No customers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($customers->hasPages()): ?>
    <div class="p-3 border-top"><?php echo e($customers->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/customers/index.blade.php ENDPATH**/ ?>