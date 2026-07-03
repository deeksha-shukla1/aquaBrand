<?php $__env->startSection('title', 'Label Designs'); ?>
<?php $__env->startSection('page-title', 'Label Design Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Label Designs</h5><small class="text-muted">Manage customer label designs</small></div>
    <a href="<?php echo e(route('label-designs.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Upload Design</a>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('label-designs.index')); ?>" method="GET" class="row g-2">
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
            <a href="<?php echo e(route('label-designs.index')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Customer</th><th>Design Name</th><th>Version</th><th>File Type</th><th>Current</th><th>Uploaded</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $designs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $design): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-semibold"><?php echo e($design->customer->company_name); ?></td>
                    <td><?php echo e($design->design_name); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo e($design->design_version); ?></span></td>
                    <td><span class="badge bg-secondary"><?php echo e(strtoupper($design->file_type)); ?></span></td>
                    <td>
                        <?php if($design->is_current): ?>
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Current</span>
                        <?php else: ?>
                            <span class="text-muted small">–</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($design->created_at->format('d M Y')); ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('label-designs.show', $design)); ?>" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="<?php echo e(route('label-designs.edit', $design)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="<?php echo e(route('label-designs.destroy', $design)); ?>" method="POST" onsubmit="return confirm('Delete this design?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">No label designs found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($designs->hasPages()): ?>
    <div class="p-3 border-top"><?php echo e($designs->withQueryString()->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/labels/index.blade.php ENDPATH**/ ?>