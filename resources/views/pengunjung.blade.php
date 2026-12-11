<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurusan PPLG - SMK Negeri 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; scroll-behavior: smooth; }
        body {
            background-color: #f3f0ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            color: #2b1d4f;
        }
        .navbar {
            background-color: #ffffff;
            padding: 14px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(105, 41, 232, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 15px;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #2b1d4f;
            flex-shrink: 0;
        }
        .nav-brand img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        .nav-brand h5 { margin: 0; font-size: 14px; font-weight: 800; color: #5618d4; }
        .nav-brand span { font-size: 11px; color: #666; display: block; }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .nav-links a {
            text-decoration: none;
            color: #444;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.2s;
        }
        .nav-links a:hover { color: #6929e8; }
        .btn-login-nav {
            background: linear-gradient(90deg, #6929e8 0%, #8b52ff 100%);
            color: white !important;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 13px;
            box-shadow: 0 4px 12px rgba(105, 41, 232, 0.25);
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 35px 20px;
        }
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .hero-section {
            background: linear-gradient(135deg, #6929e8 0%, #9862f7 100%);
            border-radius: 24px;
            padding: 45px 50px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            margin-bottom: 45px;
            box-shadow: 0 10px 25px rgba(105, 41, 232, 0.2);
        }
        .hero-content { max-width: 600px; }
        .badge-jurusan {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.2);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .hero-content h1 { margin: 0 0 12px; font-size: 32px; line-height: 1.25; }
        .hero-content p { margin: 0 0 24px; font-size: 15px; font-style: italic; opacity: 0.92; }
        .btn-hero {
            display: inline-block;
            background-color: #ffffff;
            color: #5618d4;
            padding: 12px 26px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }
        .hero-image {
            width: 175px;
            height: 175px;
            border-radius: 24px;
            background: white;
            padding: 6px;
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .hero-image img { width: 100%; height: 100%; object-fit: cover; border-radius: 18px; }
        .section-block { margin-bottom: 50px; scroll-margin-top: 85px; }
        .section-header { text-align: center; margin-bottom: 26px; }
        .section-header h3 { margin: 0 0 6px; font-size: 22px; color: #2b1d4f; }
        .section-header p { margin: 0; font-size: 14px; color: #666; }
        .about-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 24px;
        }
        .card-box {
            background: #ffffff;
            border-radius: 18px;
            padding: 28px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        .card-box h4 { margin: 0 0 14px; font-size: 17px; color: #5618d4; }
        .card-box p { margin: 0; font-size: 14px; line-height: 1.7; color: #444; }
        .fasilitas-items { list-style: none; padding: 0; margin: 0; }
        .fasilitas-items li {
            background-color: #f8f5ff;
            border: 1px solid #ebe3ff;
            padding: 11px 16px;
            border-radius: 12px;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #333;
        }
        .kurikulum-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }
        .mapel-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            border-top: 4px solid #6929e8;
        }
        .mapel-icon { font-size: 28px; margin-bottom: 10px; }
        .mapel-card h5 { margin: 0 0 8px; font-size: 16px; color: #2b1d4f; }
        .mapel-card p { margin: 0; font-size: 13px; color: #555; line-height: 1.6; }
        .guru-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }
        .guru-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px 18px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }
        .guru-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background-color: #efe9ff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin: 0 auto 12px;
        }
        .guru-card h5 { margin: 0 0 6px; font-size: 15px; color: #222; }
        .guru-badge {
            display: inline-block;
            background-color: #f2ecff;
            color: #6929e8;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }
        .my-profile-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 32px 36px;
            box-shadow: 0 6px 20px rgba(105, 41, 232, 0.08);
            display: flex;
            align-items: center;
            gap: 32px;
            max-width: 780px;
            margin: 0 auto;
            flex-wrap: wrap;
        }
        .my-avatar {
            width: 125px;
            height: 125px;
            border-radius: 50%;
            border: 4px solid #d4c2ff;
            overflow: hidden;
            flex-shrink: 0;
            background: #efe9ff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 50px;
        }
        .my-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .my-info { flex: 1; min-width: 240px; }
        .my-info h4 { margin: 0 0 4px; font-size: 20px; color: #2b1d4f; }
        .my-role {
            display: inline-block;
            background: #efe9ff;
            color: #6929e8;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 15px;
            margin-bottom: 14px;
        }
        .my-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            font-size: 13px;
            color: #444;
        }
        .my-detail-item {
            background: #f8f6ff;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #ece6ff;
        }
        .footer {
            background: linear-gradient(90deg, #6929e8 0%, #864ef7 100%);
            color: white;
            text-align: center;
            padding: 18px;
            font-size: 13px;
        }
        @media (max-width: 768px) {
            .navbar { padding: 14px 18px; }
            .hero-section { flex-direction: column; text-align: center; padding: 30px 25px; }
            .about-grid { grid-template-columns: 1fr; }
            .my-profile-card { justify-content: center; text-align: center; }
            .my-detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('pengunjung') }}" class="nav-brand">
            <img src="{{ asset('images/LOGO SMK.png') }}" alt="Logo" onerror="this.style.display='none'">
            <div>
                <h5>PPLG SMKN 4</h5>
                <span>Tasikmalaya</span>
            </div>
        </a>

        <div class="nav-links">
            <a href="#profil-jurusan">Profil Jurusan</a>
            <a href="#kurikulum">Kurikulum & Mapel</a>
            <a href="#guru-produktif">Guru Produktif</a>
            <a href="#profil-saya">Profil Saya</a>
            @auth
                <a href="{{ route('beranda.index') }}" class="btn-login-nav">🏠 Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}" class="btn-login-nav">🔑 Login Admin</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        <!-- Hero Banner -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="badge-jurusan">🎓 Kompetensi Keahlian</div>
                <h1>{{ $beranda->judul ?? 'Selamat Datang Di Jurusan PPLG' }}</h1>
                <p>{{ $beranda->subjudul ?? '"Pengembangan Perangkat Lunak Dan Gim"' }}</p>
                <a href="#profil-jurusan" class="btn-hero">Jelajahi Profil Jurusan ↓</a>
            </div>
            <div class="hero-image">
                <img src="{{ asset('images/logo.pplg.jpeg') }}" alt="PPLG SMKN 4 Tasikmalaya" onerror="this.style.display='none'">
            </div>
        </section>

        <!-- 1. Profil Jurusan -->
        <section id="profil-jurusan" class="section-block">
            <div class="section-header">
                <h3>🏫 Profil Jurusan PPLG</h3>
                <p>Mengenal lebih dekat jurusan Pengembangan Perangkat Lunak dan Gim</p>
            </div>

            <div class="about-grid">
                <div class="card-box">
                    <h4>📘 Tentang Jurusan</h4>
                    <p>{{ $beranda->tentang ?? 'PPLG adalah jurusan yang fokus pada pengembangan perangkat lunak dan gim. Di sini, siswa belajar tentang pemrograman, desain, dan teknologi terkini.' }}</p>
                </div>

                <div class="card-box">
                    <h4>⭐ Fasilitas Jurusan</h4>
                    <ul class="fasilitas-items">
                        <li>✔️ {{ $beranda->fasilitas_1 ?? 'Laboratorium Komputer' }}</li>
                        <li>✔️ {{ $beranda->fasilitas_2 ?? 'Ruang Belajar Nyaman' }}</li>
                        <li>✔️ {{ $beranda->fasilitas_3 ?? 'Akses Internet' }}</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- 2. Kurikulum & Mapel -->
        <section id="kurikulum" class="section-block">
            <div class="section-header">
                <h3>📚 Kurikulum & Mata Pelajaran</h3>
                <p>Kompetensi inti yang dipelajari siswa di jurusan PPLG</p>
            </div>

            <div class="kurikulum-grid">
                <div class="mapel-card">
                    <div class="mapel-icon">💻</div>
                    <h5>Pemrograman Web</h5>
                    <p>Mempelajari pembuatan website modern menggunakan HTML, CSS, JavaScript, PHP, dan framework Laravel.</p>
                </div>

                <div class="mapel-card">
                    <div class="mapel-icon">📱</div>
                    <h5>Pemrograman Perangkat Bergerak</h5>
                    <p>Merancang dan membangun aplikasi mobile berbasis Android serta antarmuka pengguna yang responsif.</p>
                </div>

                <div class="mapel-card">
                    <div class="mapel-icon">🗄️</div>
                    <h5>Basis Data (Database)</h5>
                    <p>Perancangan struktur data, pengelolaan MySQL, relasi tabel, dan keamanan penyimpanan data aplikasi.</p>
                </div>

                <div class="mapel-card">
                    <div class="mapel-icon">🎮</div>
                    <h5>Pemrograman Gim & PBO</h5>
                    <p>Konsep Pemrograman Berorientasi Objek (OOP), logika algoritma, serta dasar pengembangan gim interaktif.</p>
                </div>
            </div>
        </section>

        <!-- 3. Guru Produktif -->
        <section id="guru-produktif" class="section-block">
            <div class="section-header">
                <h3>👥 Guru Produktif PPLG</h3>
                <p>Tenaga pendidik profesional pengampu mata pelajaran kejuruan</p>
            </div>

            <div class="guru-grid">
                @forelse($gurus as $guru)
                    <div class="guru-card">
                        <div class="guru-avatar">👤</div>
                        <h5>{{ $guru->nama_guru }}</h5>
                        <span class="guru-badge">{{ $guru->mapel }}</span>
                    </div>
                @empty
                    <div class="card-box" style="grid-column: 1 / -1; text-align: center; color: #666;">
                        Data guru produktif belum tersedia.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 4. Profil Saya -->
        <section id="profil-saya" class="section-block" style="margin-bottom: 20px;">
            <div class="section-header">
                <h3>🙋‍♀️ Profil Saya</h3>
                <p>Informasi pembuat dan pengelola website jurusan PPLG</p>
            </div>

            <div class="my-profile-card">
                <div class="my-avatar">
                    <img src="{{ asset('images/foto.jpg') }}" alt="Foto Profil" onerror="this.outerHTML='👤'">
                </div>

                <div class="my-info">
                    <h4>{{ $profil->nama ?? ($beranda->nama_siswa ?? 'Aini Cahyaa') }}</h4>
                    <span class="my-role">🎓 Siswa / Admin PPLG</span>

                    <div class="my-detail-grid">
                        <div class="my-detail-item">
                            <strong>Kelas:</strong> {{ $beranda->kelas_siswa ?? 'XI PPLG A' }}
                        </div>
                        <div class="my-detail-item">
                            <strong>Jurusan:</strong> {{ $profil->jurusan ?? ($beranda->jurusan_siswa ?? 'PPLG') }}
                        </div>
                        <div class="my-detail-item">
                            <strong>Email:</strong> {{ $profil->email ?? 'aini@smkn4-tasikmalaya.sch.id' }}
                        </div>
                        <div class="my-detail-item">
                            <strong>No. Telepon:</strong> {{ $profil->telepon ?? '0812-3456-7890' }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer">
        SMK Negeri 4 Tasikmalaya | Jurusan PPLG © 2026
    </footer>

</body>
</html>