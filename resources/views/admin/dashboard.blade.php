@php
    $adminName = Auth::guard('admin')->user()->nama ?? 'Administrator';
    $adminRole = Auth::guard('admin')->user()->role ?? 'admin';
    $adminCount = \App\Models\Admin::count();
    $pengumumanCount = \App\Models\Pengumuman::where('is_active', true)->count();
    $layananCount = \App\Models\Layanan::where('is_active', true)->count();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PENDMA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 20px 40px;
            margin-bottom: 30px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .admin-info {
            text-align: right;
        }

        .admin-info p {
            margin: 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .admin-name {
            font-weight: 700;
            font-size: 16px;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: white;
            color: #1e3a8a;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid;
        }

        .alert-success {
            background: #dbeafe;
            color: #1e3a8a;
            border-left-color: #1e3a8a;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: #1e3a8a;
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.1);
        }

        .card-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .card-title {
            color: #1e3a8a;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .card-value {
            color: #333;
            font-size: 28px;
            font-weight: 700;
        }

        .section {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .section h2 {
            color: #1e3a8a;
            font-size: 18px;
            margin: 0 0 20px 0;
            font-weight: 700;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 15px;
        }

        .menu-item {
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
            padding: 20px;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            color: #1e3a8a;
            transition: all 0.3s ease;
            border: 2px solid #e0e7ff;
            cursor: pointer;
            display: inline-block;
        }

        .menu-item:hover {
            border-color: #1e3a8a;
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.15);
            transform: translateY(-2px);
        }

        .menu-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .menu-text {
            font-size: 13px;
            font-weight: 600;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            font-size: 14px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #1e3a8a;
        }

        .info-value {
            color: #666;
        }

        footer {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
            border-radius: 8px;
            font-size: 13px;
        }

        .back-link {
            display: inline-block;
            color: #1e3a8a;
            text-decoration: none;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }

            header {
                flex-direction: column;
                text-align: center;
                padding: 20px;
            }

            header h1 {
                width: 100%;
            }

            .admin-info {
                text-align: center;
                width: 100%;
            }

            .btn-logout {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/" class="back-link">← Kembali ke Beranda</a>

        <header>
            <div>
                <h1>👨‍💼 Dashboard Admin</h1>
            </div>
            <div class="header-right">
                <div class="admin-info">
                    <p class="admin-name">{{ $adminName }}</p>
                    <p>Role: {{ $adminRole }}</p>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">🚪 Logout</button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif

        <div class="dashboard-grid">
            <div class="card">
                <div class="card-icon">📢</div>
                <div class="card-title">Pengumuman</div>
                <div class="card-value">{{ $pengumumanCount }}</div>
            </div>
            <div class="card">
                <div class="card-icon">🛠️</div>
                <div class="card-title">Layanan</div>
                <div class="card-value">{{ $layananCount }}</div>
            </div>
            <div class="card">
                <div class="card-icon">👤</div>
                <div class="card-title">Admin</div>
                <div class="card-value">{{ $adminCount }}</div>
            </div>
        </div>

        <div class="section">
            <h2>📚 Menu Utama</h2>
            <div class="menu-grid">
                <a href="/" class="menu-item" target="_blank">
                    <div class="menu-icon">🔗</div>
                    <div class="menu-text">Lihat Website</div>
                </a>
                <a href="{{ route('admin.pengumuman.index') }}" class="menu-item">
                    <div class="menu-icon">📢</div>
                    <div class="menu-text">Kelola Pengumuman</div>
                </a>
                <a href="{{ route('admin.layanan.index') }}" class="menu-item">
                    <div class="menu-icon">🛠️</div>
                    <div class="menu-text">Kelola Layanan</div>
                </a>
                @if(auth('admin')->user()->isAdmin())
                <a href="{{ route('admin.admin-management.index') }}" class="menu-item">
                    <div class="menu-icon">👥</div>
                    <div class="menu-text">Kelola Admin</div>
                </a>
                @endif
            </div>
        </div>

        <div class="section">
            <h2>ℹ️ Informasi Sistem</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Laravel Version:</span>
                    <span class="info-value">{{ app()->version() }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">PHP Version:</span>
                    <span class="info-value">{{ phpversion() }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Environment:</span>
                    <span class="info-value">{{ config('app.env') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Database:</span>
                    <span class="info-value">{{ config('database.default') }}</span>
                </div>
            </div>
        </div>

        <footer>
            <p>© 2025 Kementerian Agama Kabupaten Nganjuk - Seksi Pendidikan Madrasah | Admin Dashboard</p>
        </footer>
    </div>
</body>
</html>
