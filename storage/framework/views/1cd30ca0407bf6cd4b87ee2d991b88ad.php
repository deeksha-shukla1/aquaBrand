<?php $__env->startSection('title', 'Revenue Report'); ?>
<?php $__env->startSection('page-title', 'Revenue Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Revenue Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="<?php echo e(route('reports.revenue')); ?>" method="GET" class="row g-2">
        <div class="col-md-2">
            <label class="form-label form-label-sm mb-1">From Date</label>
            <input type="date" name="from" class="form-control form-control-sm" value="<?php echo e($from); ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label form-label-sm mb-1">To Date</label>
            <input type="date" name="to" class="form-control form-control-sm" value="<?php echo e($to); ?>">
        </div>
        <div class="col-auto d-flex align-items-end">
            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
            <a href="<?php echo e(route('reports.revenue')); ?>" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto d-flex align-items-end">
            <span class="badge bg-success fs-6">₹<?php echo e(number_format($totalRevenue, 2)); ?> Revenue</span>
        </div>
    </form>
</div>


<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-3 fw-bold text-success">₹<?php echo e(number_format($totalRevenue, 2)); ?></div>
            <div class="text-muted">Total Revenue</div>
        </div>
    </div>
    <?php $__currentLoopData = $revenueByMode; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-4 fw-bold text-primary">₹<?php echo e(number_format($amount, 2)); ?></div>
            <div class="text-muted"><?php echo e(ucwords(str_replace('_', ' ', $mode))); ?></div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<?php if($revenueByMonth->count()): ?>
<div class="table-card p-3 mb-3">
    <h6 class="fw-bold mb-3">Revenue by Month</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <?php $__currentLoopData = $revenueByMonth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th class="text-center"><?php echo e($month); ?></th>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <?php $__currentLoopData = $revenueByMonth; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <td class="text-center fw-bold text-success">₹<?php echo e(number_format($amount, 2)); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>


<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Payment No.</th><th>Customer</th><th>Amount</th><th>Mode</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td class="fw-semibold"><?php echo e($p->payment_number); ?></td>
                    <td><?php echo e($p->customer->company_name); ?></td>
                    <td class="fw-bold text-success">₹<?php echo e(number_format($p->amount, 2)); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo e($p->payment_mode_label); ?></span></td>
                    <td><?php echo e($p->payment_date->format('d M Y')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No payments in this period.</td></tr>
                <?php endif; ?>
            </tbody>
            <?php if($payments->count()): ?>
            <tfoot class="table-light">
                <tr><th colspan="3">Total Revenue</th><th class="text-success fw-bold">₹<?php echo e(number_format($totalRevenue, 2)); ?></th><th colspan="2"></th></tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/reports/revenue.blade.php ENDPATH**/ ?>