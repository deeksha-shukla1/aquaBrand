<?php $__env->startSection('title', 'Label Types'); ?>
<?php $__env->startSection('page-title', 'Label Type Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Label Types</h5></div>
    <a href="<?php echo e(route('label-types.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Label Type</a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Label Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $labelTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td class="fw-semibold"><?php echo e($lt->label_name); ?></td>
                    <td><?php echo e($lt->description ?? '–'); ?></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('label-types.edit', $lt)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="<?php echo e(route('label-types.destroy', $lt)); ?>" method="POST" onsubmit="return confirm('Delete?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="text-center text-muted py-4">No label types found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/labels/types-index.blade.php ENDPATH**/ ?>