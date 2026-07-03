<?php $__env->startSection('title', 'Create Order'); ?>
<?php $__env->startSection('page-title', 'Create Order'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header"><h5 class="mb-0 fw-bold">Create New Order</h5></div>
<div class="table-card p-4">
    <form action="<?php echo e(route('orders.store')); ?>" method="POST" id="orderForm">
        <?php echo csrf_field(); ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                <select name="customer_id" id="customer_id" class="form-select <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">Select Customer</option>
                    <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>" <?php echo e(old('customer_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->company_name); ?> (<?php echo e($c->customer_code); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product <span class="text-danger">*</span></label>
                <select name="product_id" id="product_id" class="form-select <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <option value="">Select Product</option>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p->id); ?>"
                            data-price="<?php echo e($p->unit_price); ?>"
                            data-type="<?php echo e($p->product_type); ?>"
                            <?php echo e(old('product_id') == $p->id ? 'selected' : ''); ?>>
                            <?php echo e($p->product_name); ?> (<?php echo e($p->bottle_capacity); ?>) – ₹<?php echo e(number_format($p->unit_price,2)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                <input type="number" name="quantity" id="quantity" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('quantity', 1)); ?>" min="1" required>
                <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Unit Price (₹)</label>
                <input type="text" id="unit_price_display" class="form-control" readonly placeholder="Auto-filled">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Total Amount (₹)</label>
                <input type="text" id="total_display" class="form-control fw-bold" readonly placeholder="Auto-calculated">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Order Date <span class="text-danger">*</span></label>
                <input type="date" name="order_date" class="form-control" value="<?php echo e(old('order_date', date('Y-m-d'))); ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Delivery Date</label>
                <input type="date" name="delivery_date" class="form-control" value="<?php echo e(old('delivery_date')); ?>">
            </div>

            
            <div class="col-12" id="customFields" style="display:none">
                <hr><h6 class="fw-bold text-primary"><i class="bi bi-image me-2"></i>Custom Order Details</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Label Type</label>
                        <select name="label_type_id" class="form-select">
                            <option value="">Select Label Type</option>
                            <?php $__currentLoopData = $labelTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($lt->id); ?>" <?php echo e(old('label_type_id') == $lt->id ? 'selected' : ''); ?>><?php echo e($lt->label_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Label Design <small class="text-muted">(select customer first)</small></label>
                        <select name="label_design_id" id="label_design_id" class="form-select">
                            <option value="">Select Design Version</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions..."><?php echo e(old('notes')); ?></textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-circle me-1"></i>Create Order</button>
                <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Designs per customer (pre-loaded)
const designs = <?php echo json_encode(json_decode($designsJson, true), 512) ?>;

function calcTotal() {
    const product = document.getElementById('product_id');
    const qty     = parseInt(document.getElementById('quantity').value) || 0;
    const option  = product.options[product.selectedIndex];
    const price   = parseFloat(option.dataset.price) || 0;
    const isCustom = option.dataset.type === 'custom';

    document.getElementById('unit_price_display').value = price ? '₹' + price.toFixed(2) : '';
    document.getElementById('total_display').value = price ? '₹' + (price * qty).toFixed(2) : '';
    document.getElementById('customFields').style.display = isCustom ? 'block' : 'none';
}

function loadDesigns() {
    const customerId = document.getElementById('customer_id').value;
    const sel = document.getElementById('label_design_id');
    sel.innerHTML = '<option value="">Select Design Version</option>';
    if (designs[customerId]) {
        designs[customerId].forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.design_name + ' – ' + d.design_version + (d.is_current ? ' ✓ Current' : '');
            sel.appendChild(opt);
        });
    }
}

document.getElementById('product_id').addEventListener('change', calcTotal);
document.getElementById('quantity').addEventListener('input', calcTotal);
document.getElementById('customer_id').addEventListener('change', loadDesigns);
calcTotal();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/orders/create.blade.php ENDPATH**/ ?>