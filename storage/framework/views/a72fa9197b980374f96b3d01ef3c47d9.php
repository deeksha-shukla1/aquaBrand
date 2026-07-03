<?php $__env->startSection('title', 'Add Product'); ?>
<?php $__env->startSection('page-title', 'Add Product'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header"><h5 class="mb-0 fw-bold">Add New Product</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="<?php echo e(route('products.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="product_name" class="form-control <?php $__errorArgs = ['product_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('product_name')); ?>" required>
            <?php $__errorArgs = ['product_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product Type <span class="text-danger">*</span></label>
                <select name="product_type" class="form-select" required>
                    <option value="standard" <?php echo e(old('product_type') == 'standard' ? 'selected' : ''); ?>>Standard</option>
                    <option value="custom" <?php echo e(old('product_type') == 'custom' ? 'selected' : ''); ?>>Custom</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Shape <span class="text-danger">*</span></label>
                <select name="bottle_shape" class="form-select" required>
                    <option value="round" <?php echo e(old('bottle_shape') == 'round' ? 'selected' : ''); ?>>Round</option>
                    <option value="square" <?php echo e(old('bottle_shape') == 'square' ? 'selected' : ''); ?>>Square</option>
                    <option value="premium" <?php echo e(old('bottle_shape') == 'premium' ? 'selected' : ''); ?>>Premium</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Bottle Capacity <span class="text-danger">*</span></label>
                <select name="bottle_capacity" class="form-select" required>
                    <?php $__currentLoopData = ['250ml','500ml','1L','2L']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cap); ?>" <?php echo e(old('bottle_capacity') == $cap ? 'selected' : ''); ?>><?php echo e($cap); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Unit Price (₹) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="unit_price" class="form-control <?php $__errorArgs = ['unit_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('unit_price')); ?>" required min="0">
                <?php $__errorArgs = ['unit_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Save Product</button>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/products/create.blade.php ENDPATH**/ ?>