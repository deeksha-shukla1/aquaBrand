<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaBrand – Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #052c65 0%, #0d6efd 100%);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff; border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            width: 100%; max-width: 420px; padding: 40px;
        }
        .login-logo {
            text-align: center; margin-bottom: 28px;
        }
        .login-logo .icon-wrap {
            width: 72px; height: 72px; border-radius: 18px;
            background: linear-gradient(135deg, #052c65, #0d6efd);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 36px; color: #fff; margin-bottom: 12px;
        }
        .login-logo h4 { font-weight: 700; color: #052c65; margin: 0; }
        .login-logo p { color: #6c757d; font-size: 13px; margin: 4px 0 0; }
        .form-control { border-radius: 8px; padding: 10px 14px; }
        .btn-login {
            background: linear-gradient(135deg, #052c65, #0d6efd);
            border: none; color: #fff; padding: 12px;
            border-radius: 8px; font-weight: 600; width: 100%;
        }
        .credentials-hint {
            background: #f0f4f8; border-radius: 8px;
            padding: 12px 16px; margin-top: 20px; font-size: 12px; color: #6c757d;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        <div class="icon-wrap"><i class="bi bi-droplet-fill"></i></div>
        <h4>AquaBrand</h4>
        <p>Order Management System</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger py-2">
            <i class="bi bi-exclamation-circle me-1"></i>
            <?php echo e($errors->first()); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('login.post')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   value="<?php echo e(old('email')); ?>" placeholder="Enter your email" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   placeholder="Enter your password" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label text-muted" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
        </button>
    </form>

    <div class="credentials-hint">
        <strong>Default Credentials:</strong><br>
        Admin: admin@aquabrand.com / Admin@123<br>
        Sales: sales@aquabrand.com / Sales@123<br>
        Accounts: accounts@aquabrand.com / Accounts@123
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\aquabrand_clean\resources\views/auth/login.blade.php ENDPATH**/ ?>