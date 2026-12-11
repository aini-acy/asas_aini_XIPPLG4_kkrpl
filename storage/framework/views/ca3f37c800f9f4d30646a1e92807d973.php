<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - PPLG</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #f3f0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card-form {
            width: 100%;
            max-width: 520px;
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(105, 41, 232, 0.1);
            overflow: hidden;
        }
        .card-header-custom {
            background: linear-gradient(90deg, #6929e8 0%, #9862f7 100%);
            color: white;
            padding: 22px 28px;
        }
        .card-header-custom h5 { margin: 0; font-size: 18px; font-weight: 700; }
        .card-body { padding: 28px; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-weight: 600; font-size: 14px; color: #333; margin-bottom: 8px; }
        .form-control {
            width: 100%; padding: 12px 15px; font-size: 14px;
            border: 1.5px solid #e0d7ff; border-radius: 10px; outline: none;
        }
        .form-control:focus { border-color: #6929e8; box-shadow: 0 0 0 3px rgba(105, 41, 232, 0.15); }
        .preview-foto {
            width: 70px; height: 70px; border-radius: 50%; object-fit: cover;
            margin-bottom: 10px; border: 2px solid #d4c2ff; display: block;
        }
        .form-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 28px; }
        .btn-kembali {
            background-color: #f4f1ff; color: #5618d4; text-decoration: none;
            padding: 10px 24px; border-radius: 25px; font-size: 14px; font-weight: 600;
        }
        .btn-simpan {
            background-color: #6929e8; color: white; border: none;
            padding: 11px 28px; border-radius: 25px; font-size: 14px; font-weight: 600; cursor: pointer;
        }
    </style>
</head>
<body>

<div class="card-form">
    <div class="card-header-custom">
        <h5>✏️ Edit Profil Admin</h5>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('profil.update', $profil->id)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-group">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?php echo e($profil->nama); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo e($profil->email); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" value="<?php echo e($profil->jurusan); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?php echo e($profil->telepon); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Ganti Foto Profil (Opsional)</label>
                <?php if($profil->foto): ?>
                    <img src="<?php echo e(asset('images/profil/' . $profil->foto)); ?>" alt="Foto Saat Ini" class="preview-foto">
                <?php endif; ?>
                <input type="file" name="foto" class="form-control" accept="image/*">
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('profil.index')); ?>" class="btn-kembali">Kembali</a>
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/edit-profil.blade.php ENDPATH**/ ?>