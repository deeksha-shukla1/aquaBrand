<?php $__env->startSection('title', 'Products'); ?>
<?php $__env->startSection('page-title', 'Product Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Products</h5><small class="text-muted">Manage bottle products</small></div>
    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Product</a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Name</th><th>Type</th><th>Shape</th><th>Capacity</th><th>Unit Price</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="fw-semibold"><?php echo e($product->product_name); ?></td>
                    <td><span class="badge bg-<?php echo e($product->product_type === 'custom' ? 'warning text-dark' : 'info text-dark'); ?>"><?php echo e(ucfirst($product->product_type)); ?></span></td>
                    <td><?php echo e(ucfirst($product->bottle_shape)); ?></td>
                    <td><?php echo e($product->bottle_capacity); ?></td>
                    <td>₹<?php echo e(number_format($product->unit_price, 2)); ?></td>
                    <td><span class="badge bg-<?php echo e($product->status === 'active' ? 'success' : 'secondary'); ?>"><?php echo e(ucfirst($product->status)); ?></span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="<?php echo e(route('products.toggle-status', $product)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button class="btn btn-outline-<?php echo e($product->status === 'active' ? 'secondary' : 'success'); ?>" title="<?php echo e($product->status === 'active' ? 'Deactivate' : 'Activate'); ?>">
                                    <i class="bi bi-<?php echo e($product->status === 'active' ? 'toggle-on' : 'toggle-off'); ?>"></i>
                                </button>
                            </form>
                            <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" onsubmit="return confirm('Delete this product?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-5">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($products->hasPages()): ?>
    <div class="p-3 border-top"><?php echo e($products->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/products/index.blade.php ENDPATH**/ ?>