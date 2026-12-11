<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #f3f0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .wrapper { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 240px;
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
            background: white; border-radius: 50%; padding: 4px; object-fit: cover;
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

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            background-color: #ffffff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }
        .content-area { padding: 25px 30px; flex: 1; }
        .alert-success {
            background-color: #d1fae5; color: #065f46;
            padding: 12px 18px; border-radius: 12px; margin-bottom: 20px;
            font-size: 14px; font-weight: 600;
        }

        /* Grid Layout Utama */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 290px;
            gap: 24px;
            align-items: start;
        }

        /* Hero Banner */
        .hero-card {
            background: linear-gradient(135deg, #efe9ff 0%, #e1d4ff 100%);
            border-radius: 18px;
            padding: 28px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(105, 41, 232, 0.06);
        }
        .hero-text h2 {
            margin: 0 0 8px;
            font-size: 26px;
            color: #1f143b;
            line-height: 1.25;
        }
        .hero-text p {
            margin: 0 0 18px;
            font-style: italic;
            color: #4f4175;
            font-size: 14px;
        }
        .btn-jelajahi {
            display: inline-block;
            background-color: #b89aff;
            color: #1f143b;
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-jelajahi:hover { background-color: #a47eff; }
        .hero-avatar {
            width: 115px;
            height: 115px;
            border-radius: 16px;
            background-color: #ffffff;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }
        .hero-avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* Dua Kartu Bawah Kiri */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .info-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .info-card h5 {
            margin: 0 0 12px;
            font-size: 15px;
            color: #2b1d4f;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-card p {
            margin: 0 0 18px;
            font-size: 13px;
            line-height: 1.6;
            color: #555;
        }
        .fasilitas-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px;
            font-size: 13px;
            color: #555;
        }
        .fasilitas-list li { margin-bottom: 8px; }
        .btn-ungu {
            display: inline-block;
            align-self: flex-start;
            background-color: #6929e8;
            color: white;
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-ungu:hover { background-color: #5218c7; }

        /* Kolom Kanan */
        .right-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 20px;
        }
        .data-pplg-header {
            background: linear-gradient(90deg, #cbb0ff 0%, #b48eff 100%);
            border-radius: 12px;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }
        .guru-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 4px;
            border-bottom: 1px solid #f4f0ff;
        }
        .guru-item:last-of-type { border-bottom: none; }
        .guru-icon {
            width: 36px; height: 36px; border-radius: 50%;
            background-color: #efe9ff; display: flex;
            justify-content: center; align-items: center; font-size: 18px;
        }
        .guru-info h6 { margin: 0; font-size: 13px; color: #222; }
        .guru-info span { font-size: 11px; color: #777; }
        .link-selengkapnya {
            display: block; text-align: right; margin-top: 10px;
            font-size: 12px; color: #6929e8; text-decoration: none; font-weight: 600;
        }

        /* Kartu Siswa Bawah Kanan */
        .student-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 22px 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            text-align: center;
        }
        .student-avatar {
            width: 68px; height: 68px; border-radius: 50%;
            background-color: #efe9ff; margin: 0 auto 10px;
            overflow: hidden; display: flex; justify-content: center; align-items: center;
            font-size: 32px;
        }
        .student-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .student-card h5 { margin: 0 0 6px; font-size: 15px; color: #222; }
        .student-card p { margin: 2px 0; font-size: 12px; color: #666; }

        .footer {
            background: linear-gradient(90deg, #6929e8 0%, #864ef7 100%);
            color: white;
            padding: 12px 30px;
            font-size: 12px;
        }
        @media (max-width: 960px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            <div class="sidebar-brand">
                <img src="<?php echo e(asset('images/LOGO SMK.png')); ?>" alt="Logo" onerror="this.style.display='none'">
                <h6>SMK Negeri 4<br>Tasikmalaya</h6>
                <span>PPLG</span>
            </div>

            <div class="menu-label">Menu</div>
            <ul class="nav-menu">
                <li><a href="<?php echo e(route('beranda.index')); ?>" class="active">🏠 Beranda</a></li>
                <li><a href="<?php echo e(route('guru.index')); ?>">👥 Data PPLG</a></li>
                <li><a href="<?php echo e(route('profil.index')); ?>">👤 Profil</a></li>
            </ul>
        </div>

        <div class="logout-link">
            <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background: none; border: none; color: white; font-size: 14px; display: flex; align-items: center; gap: 8px; cursor: pointer; padding: 0; font-family: inherit;">
                    🚪 Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div style="font-size: 20px; cursor: pointer;">☰</div>
            <div style="display: flex; align-items: center; gap: 12px;">
                <a href="<?php echo e(route('pengunjung')); ?>" style="background:#f3f0ff; color:#5618d4; padding:8px 16px; border-radius:20px; text-decoration:none; font-size:13px; font-weight:600;">
                    🌐 Lihat Web Pengunjung
                </a>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('beranda.edit')); ?>" style="background:#6929e8; color:white; padding:8px 18px; border-radius:20px; text-decoration:none; font-size:13px; font-weight:600;">
                        ✏️ Edit Beranda
                    </a>
                <?php endif; ?>
                <span style="font-size: 18px;">🔔</span>
                <?php if(auth()->guard()->check()): ?>
                    <span style="font-size: 13px; font-weight: 600; color: #333;">👤 <?php echo e(Auth::user()->name); ?></span>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" style="background-color: #6929e8; color: white; padding: 8px 18px; border-radius: 20px; text-decoration: none; font-size: 13px; font-weight: 600;">
                        🔑 Login
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="content-area">
            <?php if(session('success')): ?>
                <div class="alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="dashboard-grid">
                <div>
                    <div class="hero-card">
                        <div class="hero-text">
                            <h2><?php echo e($beranda->judul); ?></h2>
                            <p><?php echo e($beranda->subjudul); ?></p>
                            <a href="<?php echo e(url('/detail-pplg')); ?>" class="btn-jelajahi">Jelajahi Jurusan →</a>
                        </div>
                        <div class="hero-avatar">
                            <img src="<?php echo e(asset('images/logo.pplg.jpeg')); ?>" alt="Avatar PPLG" onerror="this.style.display='none'">
                        </div>
                    </div>

                    <div class="info-grid">
                        <div class="info-card">
                            <div>
                                <h5>📘 Tentang Jurusan</h5>
                                <p><?php echo e($beranda->tentang); ?></p>
                            </div>
                            <a href="<?php echo e(url('/detail-pplg')); ?>" class="btn-ungu">Selengkapnya →</a>
                        </div>

                        <div class="info-card">
                            <div>
                                <h5>⭐ Fasilitas</h5>
                                <ul class="fasilitas-list">
                                    <li>✔️ <?php echo e($beranda->fasilitas_1); ?></li>
                                    <li>✔️ <?php echo e($beranda->fasilitas_2); ?></li>
                                    <li>✔️ <?php echo e($beranda->fasilitas_3); ?></li>
                                </ul>
                            </div>
                            <a href="<?php echo e(url('/fasilitas')); ?>" class="btn-ungu">Lihat Fasilitas →</a>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="right-card">
                        <div class="data-pplg-header">
                            <div style="font-size: 24px;">👥</div>
                            <div>
                                <h6 style="margin: 0; font-size: 14px; color: #1f143b;">Data PPLG</h6>
                                <span style="font-size: 11px; color: #3c2b66;">Data Jurusan PPLG</span>
                            </div>
                        </div>

                        <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="guru-item">
                                <div class="guru-icon">👤</div>
                                <div class="guru-info">
                                    <h6><?php echo e($guru->nama_guru); ?></h6>
                                    <span><?php echo e($guru->mapel); ?></span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p style="font-size: 12px; color: #777; text-align: center;">Belum ada data guru.</p>
                        <?php endif; ?>

                        <a href="<?php echo e(route('guru.index')); ?>" class="link-selengkapnya">Selengkapnya →</a>
                    </div>

                    <div class="student-card">
                        <div class="student-avatar">
                            <img src="<?php echo e(asset('images/foto.jpg')); ?>" alt="Siswa" onerror="this.style.display='none'">
                        </div>
                        <h5><?php echo e($beranda->nama_siswa); ?></h5>
                        <p>🎓 Kelas : <?php echo e($beranda->kelas_siswa); ?></p>
                        <p>📍 Jurusan : <?php echo e($beranda->jurusan_siswa); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            SMK Negeri 4 Tasikmalaya | PPLG © 2026
        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\laragon\www\projek-aini-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>