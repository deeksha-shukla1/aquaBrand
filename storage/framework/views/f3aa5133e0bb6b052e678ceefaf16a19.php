<?php $__env->startSection('title', 'Edit Product'); ?>
<?php $__env->startSection('page-title', 'Edit Product'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header"><h5 class="mb-0 fw-bold">Edit Product</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="<?php echo e(route('products.update', $product)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="product_name" class="form-control" value="<?php echo e(old('product_name', $product->product_name)); ?>" required>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Type</label>
                <select name="product_type" class="form-select">
                    <option value="standard" <?php echo e(old('product_type', $product->product_type) == 'standard' ? 'selected' : ''); ?>>Standard</option>
                    <option value="custom" <?php echo e(old('product_type', $product->product_type) == 'custom' ? 'selected' : ''); ?>>Custom</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Shape</label>
                <select name="bottle_shape" class="form-select">
                    <?php $__currentLoopData = ['round','square','premium']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shape): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($shape); ?>" <?php echo e(old('bottle_shape', $product->bottle_shape) == $shape ? 'selected' : ''); ?>><?php echo e(ucfirst($shape)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Capacity</label>
                <select name="bottle_capacity" class="form-select">
                    <?php $__currentLoopData = ['250ml','500ml','1L','2L']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cap); ?>" <?php echo e(old('bottle_capacity', $product->bottle_capacity) == $cap ? 'selected' : ''); ?>><?php echo e($cap); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Unit Price (₹)</label>
                <input type="number" step="0.01" name="unit_price" class="form-control" value="<?php echo e(old('unit_price', $product->unit_price)); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?php echo e(old('status', $product->status) == 'active' ? 'selected' : ''); ?>>Active</option>
                    <option value="inactive" <?php echo e(old('status', $product->status) == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Product</button>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/products/edit.blade.php ENDPATH**/ ?>