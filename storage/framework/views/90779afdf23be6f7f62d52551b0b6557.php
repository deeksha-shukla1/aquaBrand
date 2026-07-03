<?php $__env->startSection('title', 'Edit Label Type'); ?>
<?php $__env->startSection('page-title', 'Edit Label Type'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h5 class="fw-bold mb-4">Edit Label Type</h5>
    <form action="<?php echo e(route('label-types.update', $labelType)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Label Name <span class="text-danger">*</span></label>
            <input type="text" name="label_name" class="form-control" value="<?php echo e(old('label_name', $labelType->label_name)); ?>" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3"><?php echo e(old('description', $labelType->description)); ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="<?php echo e(route('label-types.index')); ?>" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/labels/types-edit.blade.php ENDPATH**/ ?>