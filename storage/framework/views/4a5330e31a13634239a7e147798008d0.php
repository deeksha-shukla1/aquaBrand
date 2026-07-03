<?php $__env->startSection('title', 'Add Payment'); ?>
<?php $__env->startSection('page-title', 'Add Payment'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header"><h5 class="mb-0 fw-bold">Record New Payment</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="<?php echo e(route('payments.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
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
                    <option value="<?php echo e($c->id); ?>" <?php echo e(old('customer_id') == $c->id ? 'selected' : ''); ?>><?php echo e($c->company_name); ?></option>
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
        <div class="mb-3">
            <label class="form-label fw-semibold">Order <span class="text-danger">*</span></label>
            <select name="order_id" id="order_id" class="form-select <?php $__errorArgs = ['order_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                <option value="">Select Customer first</option>
                <?php if($selectedOrder): ?>
                    <option value="<?php echo e($selectedOrder->id); ?>" selected><?php echo e($selectedOrder->order_number); ?> – ₹<?php echo e(number_format($selectedOrder->outstanding_amount, 2)); ?> outstanding</option>
                <?php endif; ?>
            </select>
            <?php $__errorArgs = ['order_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div id="outstandingInfo" class="alert alert-info py-2 mb-3" style="display:none">
            <small><strong>Outstanding Amount:</strong> <span id="outstandingAmt"></span></small>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
                <input type="date" name="payment_date" class="form-control" value="<?php echo e(old('payment_date', date('Y-m-d'))); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="amount" class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('amount')); ?>" required min="0.01" placeholder="0.00">
                <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Mode <span class="text-danger">*</span></label>
                <select name="payment_mode" class="form-select" required>
                    <?php $__currentLoopData = ['cash'=>'Cash','upi'=>'UPI','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>" <?php echo e(old('payment_mode') == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Remarks</label>
                <input type="text" name="remarks" class="form-control" value="<?php echo e(old('remarks')); ?>" placeholder="Optional notes">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Save Payment</button>
            <a href="<?php echo e(route('payments.index')); ?>" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Load orders by customer (AJAX-like using embedded data)
const allOrders = <?php echo json_encode(json_decode($allOrdersJson, true), 512) ?>;

document.getElementById('customer_id').addEventListener('change', function() {
    const customerId = this.value;
    const orderSel   = document.getElementById('order_id');
    const info       = document.getElementById('outstandingInfo');

    orderSel.innerHTML = '<option value="">Select Order</option>';
    info.style.display = 'none';

    const customerOrders = allOrders.filter(o => o.customer_id == customerId);
    customerOrders.forEach(o => {
        const outstanding = parseFloat(o.outstanding).toFixed(2);
        const opt = document.createElement('option');
        opt.value = o.id;
        opt.textContent = o.order_number + ' – ₹' + outstanding + ' outstanding';
        opt.dataset.outstanding = outstanding;
        orderSel.appendChild(opt);
    });
});

document.getElementById('order_id').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const info = document.getElementById('outstandingInfo');
    if (opt.dataset.outstanding) {
        document.getElementById('outstandingAmt').textContent = '₹' + opt.dataset.outstanding;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/payments/create.blade.php ENDPATH**/ ?>