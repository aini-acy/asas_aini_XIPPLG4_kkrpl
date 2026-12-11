<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #efe9ff 0%, #dcd0ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(105, 41, 232, 0.15);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #6929e8 0%, #9862f7 100%);
            color: white;
            text-align: center;
            padding: 32px 25px;
        }
        .login-header img {
            width: 65px;
            height: 65px;
            background: white;
            border-radius: 50%;
            padding: 4px;
            margin-bottom: 10px;
        }
        .login-header h4 { margin: 0 0 4px; font-size: 20px; }
        .login-header p { margin: 0; font-size: 13px; opacity: 0.9; }
        .login-body { padding: 30px; }
        .alert-error {
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid #e0d7ff;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
        }
        .form-control:focus {
            border-color: #6929e8;
            box-shadow: 0 0 0 3px rgba(105, 41, 232, 0.15);
        }
        .btn-login {
            width: 100%;
            background: linear-gradient(90deg, #6929e8 0%, #8b52ff 100%);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-login:hover { opacity: 0.92; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6929e8;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" onerror="this.style.display='none'">
        <h4>Login Admin PPLG</h4>
        <p>SMK Negeri 4 Tasikmalaya</p>
    </div>

    <div class="login-body">
        <?php if($errors->any()): ?>
            <div class="alert-error">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label class="form-label">Email Admin</label>
                <input type="email" name="email" class="form-control" placeholder="admin@smkn4.sch.id" value="<?php echo e(old('email')); ?>" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-login">🔑 Masuk</button>
        </form>

        <a href="<?php echo e(route('pengunjung')); ?>" class="back-link">← Kembali ke Halaman Pengunjung</a>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/login.blade.php ENDPATH**/ ?>