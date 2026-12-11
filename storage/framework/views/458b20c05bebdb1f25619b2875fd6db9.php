<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Beranda - PPLG</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #f3f0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 30px 20px;
            display: flex;
            justify-content: center;
        }
        .card-form {
            width: 100%;
            max-width: 650px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(105, 41, 232, 0.1);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(90deg, #6929e8 0%, #9862f7 100%);
            color: white;
            padding: 22px 28px;
        }
        .card-header h4 { margin: 0; font-size: 18px; }
        .card-body { padding: 28px; }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #6929e8;
            margin: 20px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #efe9ff;
        }
        .form-group { margin-bottom: 15px; }
        .form-label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: #333;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px;
            font-size: 14px;
            border: 1.5px solid #e0d7ff;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
        }
        .form-control:focus { border-color: #6929e8; }
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 28px;
        }
        .btn-kembali {
            background: #f4f1ff;
            color: #5618d4;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
        }
        .btn-simpan {
            background: #6929e8;
            color: white;
            border: none;
            padding: 11px 28px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="card-form">
    <div class="card-header">
        <h4>✏️ Edit Konten Beranda</h4>
    </div>
    <div class="card-body">
        <form action="<?php echo e(route('beranda.update')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="section-title" style="margin-top: 0;">Banner Sambutan</div>
            <div class="form-group">
                <label class="form-label">Judul Utama</label>
                <input type="text" name="judul" class="form-control" value="<?php echo e($beranda->judul); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Subjudul / Slogan</label>
                <input type="text" name="subjudul" class="form-control" value="<?php echo e($beranda->subjudul); ?>" required>
            </div>

            <div class="section-title">Tentang Jurusan</div>
            <div class="form-group">
                <label class="form-label">Deskripsi Jurusan</label>
                <textarea name="tentang" rows="3" class="form-control" required><?php echo e($beranda->tentang); ?></textarea>
            </div>

            <div class="section-title">Fasilitas</div>
            <div class="form-group">
                <label class="form-label">Fasilitas 1</label>
                <input type="text" name="fasilitas_1" class="form-control" value="<?php echo e($beranda->fasilitas_1); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Fasilitas 2</label>
                <input type="text" name="fasilitas_2" class="form-control" value="<?php echo e($beranda->fasilitas_2); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Fasilitas 3</label>
                <input type="text" name="fasilitas_3" class="form-control" value="<?php echo e($beranda->fasilitas_3); ?>" required>
            </div>

            <div class="section-title">Kartu Profil Siswa</div>
            <div class="form-group">
                <label class="form-label">Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" value="<?php echo e($beranda->nama_siswa); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas_siswa" class="form-control" value="<?php echo e($beranda->kelas_siswa); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jurusan</label>
                <input type="text" name="jurusan_siswa" class="form-control" value="<?php echo e($beranda->jurusan_siswa); ?>" required>
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('beranda.index')); ?>" class="btn-kembali">Kembali</a>
                <button type="submit" class="btn-simpan">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/edit-beranda.blade.php ENDPATH**/ ?>