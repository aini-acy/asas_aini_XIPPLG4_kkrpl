<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #f3f0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .wrapper { display: flex; min-height: 100vh; }
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #6929e8 0%, #5618d4 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 25px 0;
            flex-shrink: 0;
        }
        .sidebar-brand { text-align: center; padding: 0 20px 25px; }
        .sidebar-brand img {
            width: 65px; height: 65px; margin-bottom: 10px;
            background: white; border-radius: 50%; padding: 4px;
        }
        .sidebar-brand h6 { font-size: 13px; margin: 0; font-weight: 600; line-height: 1.4; }
        .sidebar-brand span { font-weight: 800; font-size: 16px; }
        .menu-label { font-size: 11px; color: #d8c7ff; padding: 0 25px; margin-bottom: 10px; }
        .nav-menu { list-style: none; padding: 0; margin: 0; }
        .nav-menu li { margin-bottom: 8px; padding-right: 20px; }
        .nav-menu a {
            display: flex; align-items: center; gap: 10px; padding: 12px 25px;
            color: white; text-decoration: none; font-size: 14px; font-weight: 500;
            border-radius: 0 25px 25px 0; transition: 0.2s;
        }
        .nav-menu a:hover { background-color: rgba(255, 255, 255, 0.15); }
        .nav-menu a.active {
            background-color: #ffffff; color: #5618d4; font-weight: 700;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .logout-link { padding: 0 25px; }
        .btn-logout-sidebar {
            background: none; border: none; color: white; font-size: 14px;
            display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 0;
            font-family: inherit;
        }
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .topbar {
            background-color: #ffffff; padding: 15px 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }
        .content-area { padding: 30px; flex: 1; }
        .alert-success {
            background-color: #d1fae5; color: #065f46;
            padding: 14px 20px; border-radius: 12px; margin-bottom: 20px;
            font-size: 14px; font-weight: 600;
        }
        .header-banner {
            background: linear-gradient(90deg, #b88cff 0%, #9862f7 100%);
            border-radius: 16px; padding: 25px 30px; color: white;
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 25px; box-shadow: 0 6px 15px rgba(152, 98, 247, 0.2);
        }
        .btn-tambah {
            background-color: #6929e8; color: white;
            padding: 10px 22px; border-radius: 25px;
            font-size: 14px; font-weight: 600; text-decoration: none; transition: 0.2s;
        }
        .btn-tambah:hover { background-color: #5218c7; }
        .table-card {
            background-color: #ffffff; border-radius: 16px; padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background-color: #efe9ff; color: #4b1d9e;
            padding: 14px; font-weight: 700; text-align: center; font-size: 14px;
        }
        thead th:first-child { border-radius: 10px 0 0 10px; }
        thead th:last-child { border-radius: 0 10px 10px 0; }
        tbody td {
            padding: 14px; text-align: center;
            border-bottom: 1px solid #f2efff; color: #333; font-size: 14px;
        }
        .btn-aksi {
            font-size: 16px; padding: 5px 8px; border-radius: 6px; transition: 0.2s;
        }
        .btn-aksi:hover { background-color: #f0eaff; }
        .pagination-wrap {
            margin-top: 20px; display: flex; justify-content: center; gap: 6px;
        }
        .footer {
            background: linear-gradient(90deg, #6929e8 0%, #864ef7 100%);
            color: white; padding: 12px 30px; font-size: 12px;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="sidebar-brand">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" onerror="this.style.display='none'">
                <h6>SMK Negeri 4<br>Tasikmalaya</h6>
                <span>PPLG</span>
            </div>

            <div class="menu-label">Menu</div>
            <ul class="nav-menu">
                <li>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('beranda.index')); ?>">🏠 Beranda</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('pengunjung')); ?>">🏠 Beranda</a>
                    <?php endif; ?>
                </li>
                <li><a href="<?php echo e(route('guru.index')); ?>" class="active">👥 Data PPLG</a></li>
                <li><a href="<?php echo e(route('profil.index')); ?>">👤 Profil</a></li>
            </ul>
        </div>

        <div class="logout-link">
            <?php if(auth()->guard()->check()): ?>
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-logout-sidebar">🚪 Logout</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" style="color: white; text-decoration: none; font-size: 14px;">🔑 Login</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <div style="font-size: 20px; cursor: pointer;">☰</div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span style="font-size: 18px;">🔔</span>
                <?php if(auth()->guard()->check()): ?>
                    <span style="font-size: 13px; font-weight: 600; color: #333;">👤 <?php echo e(Auth::user()->name); ?></span>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" style="background-color: #6929e8; color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 600;">
                        🔑 Login
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="content-area">
            <?php if(session('success')): ?>
                <div class="alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="header-banner">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 36px;">👥</div>
                    <div>
                        <h3 style="margin: 0 0 4px; font-size: 22px;">Data Guru</h3>
                        <p style="margin: 0; font-size: 13px; opacity: 0.9;">Daftar guru pengajar di jurusan PPLG</p>
                    </div>
                </div>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('guru.create')); ?>" class="btn-tambah">+ Tambah Data</a>
                <?php endif; ?>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th width="35%">Nama Guru</th>
                            <th width="35%">Mapel</th>
                            <?php if(auth()->guard()->check()): ?>
                                <th width="20%">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($gurus->firstItem() + $index); ?></td>
                                <td><?php echo e($guru->nama_guru); ?></td>
                                <td><?php echo e($guru->mapel); ?></td>
                                <?php if(auth()->guard()->check()): ?>
                                    <td>
                                        <div style="display: flex; justify-content: center; align-items: center; gap: 10px;">
                                            <a href="<?php echo e(route('guru.edit', $guru->id)); ?>" class="btn-aksi" title="Edit Data" style="text-decoration: none;">
                                                ✏️
                                            </a>
                                            <form action="<?php echo e(route('guru.destroy', $guru->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin menghapus data guru ini?');" style="margin: 0;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn-aksi" title="Hapus Data" style="background: none; border: none; cursor: pointer;">
                                                    🗑️
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" style="color: #777; padding: 25px;">Belum ada data guru.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <div class="pagination-wrap">
                    <?php echo e($gurus->links()); ?>

                </div>
            </div>
        </div>

        <div class="footer">
            SMK Negeri 4 Tasikmalaya | PPLG © 2026
    </div>
</div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/guru.blade.php ENDPATH**/ ?>