@php
    $adminName = Auth::guard('admin')->user()->nama ?? 'Administrator';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengumuman - Admin</title>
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
            font-size: 24px;
            font-weight: 700;
        }

        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #1e3a8a;
            color: white;
        }

        .btn-primary:hover {
            background: #1e40af;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: white;
            color: #1e3a8a;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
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

        .section {
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section h2 {
            color: #1e3a8a;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            background: #f3f4f6;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 700;
            color: #1e3a8a;
            border-bottom: 2px solid #e5e7eb;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-berita {
            background: #bfdbfe;
            color: #1e40af;
        }

        .badge-pengumuman {
            background: #fcd34d;
            color: #78350f;
        }

        .badge-info {
            background: #d1d5db;
            color: #1f2937;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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

        .empty-message {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
            font-size: 16px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            text-decoration: none;
            color: #1e3a8a;
            font-size: 14px;
        }

        .pagination a:hover {
            background: #f3f4f6;
        }

        .pagination .active span {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
            }

            .section-header {
                flex-direction: column;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 8px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/admin/dashboard" class="back-link">← Kembali ke Dashboard</a>

        <header>
            <h1>📢 Kelola Pengumuman</h1>
            <div class="header-right">
                <form action="{{ route('admin.logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">🚪 Logout</button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif

        <div class="section">
            <div class="section-header">
                <h2>Daftar Pengumuman</h2>
                @if(auth('admin')->user()->isAdmin())
                <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary">➕ Tambah Pengumuman</a>
                @endif
            </div>

            @if ($pengumuman->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengumuman as $item)
                            <tr>
                                <td>
                                    @if($item->gambar_pengumuman && count($item->gambar_pengumuman) > 0)
                                        <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                                            @foreach($item->gambar_pengumuman->take(2) as $gambar)
                                                <img src="{{ asset($gambar->gambar) }}" alt="{{ $item->judul }}" style="max-width: 40px; max-height: 40px; border-radius: 4px; object-fit: cover;">
                                            @endforeach
                                            @if(count($item->gambar_pengumuman) > 2)
                                                <div style="width: 40px; height: 40px; border-radius: 4px; background: #f0f4ff; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #1e3a8a; font-weight: 600;">+{{ count($item->gambar_pengumuman) - 2 }}</div>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: #9ca3af; font-size: 12px;">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ Str::limit($item->judul, 40) }}</strong>
                                    <br>
                                    <small style="color: #9ca3af;">{{ Str::limit($item->isi, 50) }}</small>
                                </td>
                                <td>
                                    @if ($item->kategori === 'berita')
                                        <span class="badge badge-berita">Berita</span>
                                    @elseif ($item->kategori === 'pengumuman')
                                        <span class="badge badge-pengumuman">Pengumuman</span>
                                    @else
                                        <span class="badge badge-info">Info</span>
                                    @endif
                                </td>
                                <td>{{ $item->tanggal_mulai->format('d M Y H:i') }}</td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="badge badge-active">✓ Aktif</span>
                                    @else
                                        <span class="badge badge-inactive">✗ Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('admin.pengumuman.edit', $item->id) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                                        @if(auth('admin')->user()->isAdmin())
                                        <form action="{{ route('admin.pengumuman.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination">
                    {{ $pengumuman->links() }}
                </div>
            @else
                <div class="empty-message">
                    📭 Belum ada pengumuman. <a href="{{ route('admin.pengumuman.create') }}" style="color: #1e3a8a; text-decoration: underline;">Buat yang pertama</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
