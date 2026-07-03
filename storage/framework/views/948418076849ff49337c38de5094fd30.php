<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'AquaBrand'); ?> – Order Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand-primary: #0d6efd;
            --brand-dark: #052c65;
            --sidebar-width: 260px;
        }
        body { background: #f0f4f8; font-family: 'Segoe UI', sans-serif; }
        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #052c65 0%, #0d6efd 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: all .3s;
            overflow-y: auto;
        }
        #sidebar .brand {
            padding: 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        #sidebar .brand h5 { color: #fff; margin: 0; font-weight: 700; }
        #sidebar .brand small { color: rgba(255,255,255,.65); font-size: 11px; }
        #sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: 10px 20px;
            border-radius: 0;
            display: flex; align-items: center; gap: 10px;
            font-size: 14px;
            transition: all .2s;
        }
        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.18);
            border-left: 3px solid #fff;
        }
        #sidebar .nav-section {
            color: rgba(255,255,255,.45);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 16px 20px 6px;
        }
        /* Main */
        #main { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar {
            background: #fff;
            padding: 12px 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,.08);
            display: flex; align-items: center; justify-content: space-between;
        }
        .content-area { padding: 24px; }
        /* Cards */
        .stat-card {
            border: none; border-radius: 12px;
            background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.06);
            padding: 20px; position: relative; overflow: hidden;
        }
        .stat-card .icon {
            width: 56px; height: 56px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }
        .page-header {
            background: #fff; border-radius: 10px;
            padding: 16px 20px; margin-bottom: 20px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .table-card {
            background: #fff; border-radius: 10px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
            overflow: hidden;
        }
        .table > thead > tr > th {
            background: #f8f9fa;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6c757d;
            border-bottom: 2px solid #dee2e6;
            padding: 12px 16px;
        }
        .table > tbody > tr > td { padding: 12px 16px; vertical-align: middle; }
        .badge { font-size: 11px; font-weight: 500; padding: 5px 10px; }
        @media (max-width: 768px) {
            #sidebar { width: 0; overflow: hidden; }
            #sidebar.show { width: var(--sidebar-width); }
            #main { margin-left: 0; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<div id="sidebar">
    <div class="brand">
        <h5><i class="bi bi-droplet-fill me-2"></i>AquaBrand</h5>
        <small>Order Management System</small>
    </div>
    <nav class="mt-2">
        <div class="nav-section">Main</div>
        <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Master Data</div>
        <a href="<?php echo e(route('customers.index')); ?>" class="nav-link <?php echo e(request()->routeIs('customers.*') ? 'active' : ''); ?>">
            <i class="bi bi-people"></i> Customers
        </a>
        <?php if(auth()->user()->isAdmin()): ?>
        <a href="<?php echo e(route('products.index')); ?>" class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>">
            <i class="bi bi-box-seam"></i> Products
        </a>
        <a href="<?php echo e(route('label-types.index')); ?>" class="nav-link <?php echo e(request()->routeIs('label-types.*') ? 'active' : ''); ?>">
            <i class="bi bi-tags"></i> Label Types
        </a>
        <?php endif; ?>
        <a href="<?php echo e(route('label-designs.index')); ?>" class="nav-link <?php echo e(request()->routeIs('label-designs.*') ? 'active' : ''); ?>">
            <i class="bi bi-image"></i> Label Designs
        </a>

        <div class="nav-section">Operations</div>
        <a href="<?php echo e(route('orders.index')); ?>" class="nav-link <?php echo e(request()->routeIs('orders.*') ? 'active' : ''); ?>">
            <i class="bi bi-cart3"></i> Orders
        </a>
        <a href="<?php echo e(route('payments.index')); ?>" class="nav-link <?php echo e(request()->routeIs('payments.*') ? 'active' : ''); ?>">
            <i class="bi bi-cash-coin"></i> Payments
        </a>
        <a href="<?php echo e(route('invoices.index')); ?>" class="nav-link <?php echo e(request()->routeIs('invoices.*') ? 'active' : ''); ?>">
            <i class="bi bi-receipt"></i> Invoices
        </a>

        <div class="nav-section">Reports</div>
        <a href="<?php echo e(route('reports.customers')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.customers') ? 'active' : ''); ?>">
            <i class="bi bi-person-lines-fill"></i> Customer Report
        </a>
        <a href="<?php echo e(route('reports.orders')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.orders') ? 'active' : ''); ?>">
            <i class="bi bi-clipboard-data"></i> Order Report
        </a>
        <a href="<?php echo e(route('reports.payments')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.payments') ? 'active' : ''); ?>">
            <i class="bi bi-bar-chart-line"></i> Payment Report
        </a>
        <a href="<?php echo e(route('reports.outstanding')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.outstanding') ? 'active' : ''); ?>">
            <i class="bi bi-exclamation-circle"></i> Outstanding
        </a>
        <a href="<?php echo e(route('reports.revenue')); ?>" class="nav-link <?php echo e(request()->routeIs('reports.revenue') ? 'active' : ''); ?>">
            <i class="bi bi-graph-up-arrow"></i> Revenue Report
        </a>

        <?php if(auth()->user()->isAdmin()): ?>
        <div class="nav-section">Admin</div>
        <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
            <i class="bi bi-person-gear"></i> Users
        </a>
        <?php endif; ?>
    </nav>
</div>


<div id="main">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <span class="fw-semibold text-muted"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">
                <i class="bi bi-person-circle me-1"></i>
                <?php echo e(auth()->user()->name); ?>

                <span class="badge bg-secondary ms-1"><?php echo e(auth()->user()->getRoleLabel()); ?></span>
            </span>
            <a href="<?php echo e(route('password.change')); ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-key"></i>
            </a>
            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                <?php echo csrf_field(); ?>
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="content-area">
        
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/layouts/app.blade.php ENDPATH**/ ?>