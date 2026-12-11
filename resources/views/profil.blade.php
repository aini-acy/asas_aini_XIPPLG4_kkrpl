<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - PPLG SMKN 4 Tasikmalaya</title>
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
        .logout-link a {
            color: white; text-decoration: none; font-size: 14px;
            display: flex; align-items: center; gap: 8px;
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
        .profile-card {
            background-color: #ffffff; border-radius: 16px; padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            display: flex; gap: 35px; align-items: center; flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .profile-avatar { text-align: center; min-width: 170px; }
        .avatar-circle {
            width: 110px; height: 110px; background-color: #e9dfff; border-radius: 50%;
            display: flex; justify-content: center; align-items: center;
            font-size: 50px; margin: 0 auto 12px; overflow: hidden;
            border: 3px solid #d4c2ff;
        }
        .avatar-circle img {
            width: 100%; height: 100%; object-fit: cover;
        }
        .profile-avatar h4 { margin: 0 0 4px; color: #333; font-size: 18px; }
        .profile-avatar span { color: #7c4dff; font-size: 13px; font-weight: 600; }
        .profile-details { flex: 1; min-width: 260px; }
        .detail-row { display: flex; align-items: center; margin-bottom: 14px; gap: 15px; }
        .detail-label { width: 120px; font-weight: 600; font-size: 14px; color: #555; }
        .detail-value {
            flex: 1; background-color: #f8f6ff; border: 1px solid #ece6ff;
            padding: 11px 16px; border-radius: 10px; font-size: 14px; color: #333;
        }
        .card-actions {
            display: flex; gap: 10px; margin-top: 15px; justify-content: flex-end;
        }
        .btn-edit-sm {
            background-color: #6929e8; color: white; text-decoration: none;
            padding: 8px 18px; border-radius: 20px; font-size: 13px; font-weight: 600;
        }
        .btn-hapus-sm {
            background-color: #fee2e2; color: #dc2626; border: none;
            padding: 8px 18px; border-radius: 20px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-kembali {
            display: inline-block; margin-top: 10px; background-color: #6929e8;
            color: white; text-decoration: none; padding: 10px 24px;
            border-radius: 25px; font-size: 14px; font-weight: 600;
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
                <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.style.display='none'">
                <h6>SMK Negeri 4<br>Tasikmalaya</h6>
                <span>PPLG</span>
            </div>
            <div class="menu-label">Menu</div>
            <ul class="nav-menu">
                <li><a href="{{ url('/') }}">🏠 Beranda</a></li>
                <li><a href="{{ url('/guru') }}">👥 Data PPLG</a></li>
                <li><a href="{{ url('/profil') }}" class="active">👤 Profil</a></li>
            </ul>
        </div>
        <div class="logout-link">
            <a href="{{ url('/login') }}">🚪 Logout</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar dengan Tombol Login -->
        <div class="topbar">
            <div style="font-size: 20px; cursor: pointer;">☰</div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span style="font-size: 18px;">🔔</span>
                <a href="{{ url('/login') }}" style="background-color: #6929e8; color: white; padding: 8px 20px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 600;">
                    🔑 Login
                </a>
            </div>
        </div>

        <div class="content-area">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif

            <div class="header-banner">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 36px;">👤</div>
                    <div>
                        <h3 style="margin: 0 0 4px; font-size: 22px;">Profil</h3>
                        <p style="margin: 0; font-size: 13px; opacity: 0.9;">Informasi akun admin PPLG</p>
                    </div>
                </div>
                <a href="{{ route('profil.create') }}" class="btn-tambah">+ Tambah Profil</a>
            </div>

            @forelse ($profils as $profil)
                <div class="profile-card">
                    <div class="profile-avatar">
                        <div class="avatar-circle">
                            <img src="{{ asset('images/foto.jpg') }}" alt="Foto Profil">
                        </div>
                        <h4>{{ $profil->nama }}</h4>
                        <span>Administrator</span>
                    </div>

                    <div class="profile-details">
                        <div class="detail-row">
                            <div class="detail-label">👤 Nama</div>
                            <div class="detail-value">{{ $profil->nama }}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">✉️ Email</div>
                            <div class="detail-value">{{ $profil->email }}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">🎓 Jurusan</div>
                            <div class="detail-value">{{ $profil->jurusan }}</div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">📞 No. Telepon</div>
                            <div class="detail-value">{{ $profil->telepon }}</div>
                        </div>

                        <div class="card-actions">
                            <a href="{{ route('profil.edit', $profil->id) }}" class="btn-edit-sm">✏️ Edit Profil</a>
                            <form action="{{ route('profil.destroy', $profil->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus profil ini?');" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus-sm">🗑️ Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="profile-card" style="justify-content: center; color: #666;">
                    Belum ada data profil. Silakan klik tombol "+ Tambah Profil" di atas.
                </div>
            @endforelse
            <a href="{{ url('/') }}" class="btn-kembali">← Kembali</a>
        </div>

        <div class="footer">
            SMK Negeri 4 Tasikmalaya | PPLG © 2025
        </div>
    </div>
</div>

</body>
</html>