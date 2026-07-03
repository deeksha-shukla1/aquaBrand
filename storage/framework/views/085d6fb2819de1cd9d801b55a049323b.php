<?php $__env->startSection('title', 'Edit Customer'); ?>
<?php $__env->startSection('page-title', 'Edit Customer'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h5 class="mb-0 fw-bold">Edit Customer – <?php echo e($customer->customer_code); ?></h5>
</div>
<div class="table-card p-4">
    <form action="<?php echo e(route('customers.update', $customer)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Customer Code</label>
                <input type="text" class="form-control" value="<?php echo e($customer->customer_code); ?>" readonly>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control <?php $__errorArgs = ['company_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('company_name', $customer->company_name)); ?>" required>
                <?php $__errorArgs = ['company_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contact Person <span class="text-danger">*</span></label>
                <input type="text" name="contact_person" class="form-control"
                       value="<?php echo e(old('contact_person', $customer->contact_person)); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                <input type="text" name="mobile" class="form-control"
                       value="<?php echo e(old('mobile', $customer->mobile)); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $customer->email)); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">GST Number</label>
                <input type="text" name="gst_number" class="form-control" value="<?php echo e(old('gst_number', $customer->gst_number)); ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Customer Type <span class="text-danger">*</span></label>
                <select name="customer_type" class="form-select" required>
                    <?php $__currentLoopData = ['hotel'=>'Hotel','restaurant'=>'Restaurant','hospital'=>'Hospital','school'=>'School','corporate_office'=>'Corporate Office','event_organizer'=>'Event Organizer','distributor'=>'Distributor','other'=>'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($val); ?>" <?php echo e(old('customer_type', $customer->customer_type) == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?php echo e(old('status', $customer->status) == 'active' ? 'selected' : ''); ?>>Active</option>
                    <option value="inactive" <?php echo e(old('status', $customer->status) == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="3" required><?php echo e(old('address', $customer->address)); ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Customer</button>
                <a href="<?php echo e(route('customers.index')); ?>" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/customers/edit.blade.php ENDPATH**/ ?>