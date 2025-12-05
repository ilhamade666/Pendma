@extends('layouts.app')

@section('title', 'Beranda - PENDMA')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        padding: 80px 40px;
        border-radius: 8px;
        margin-bottom: 50px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .hero-section h1 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .hero-section p {
        font-size: 18px;
        opacity: 0.95;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    .hero-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn {
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background-color: white;
        color: #1e3a8a;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(255, 255, 255, 0.3);
    }

    .btn-secondary {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        border: 2px solid white;
    }

    .btn-secondary:hover {
        background-color: white;
        color: #1e3a8a;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .feature-card {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: all 0.3s ease;
        border-top: 4px solid #1e3a8a;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .feature-card .icon {
        font-size: 40px;
        margin-bottom: 15px;
    }

    .feature-card h3 {
        color: #1e3a8a;
        font-size: 18px;
        margin-bottom: 12px;
        font-weight: 600;
    }

    .feature-card p {
        color: #666;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    .services-section {
        background: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 50px;
    }

    .section-title {
        color: #1e3a8a;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: center;
    }

    .section-subtitle {
        color: #666;
        font-size: 15px;
        text-align: center;
        margin-bottom: 30px;
    }

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .service-item {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 6px;
        text-align: center;
        transition: all 0.3s ease;
        border-left: 4px solid #1e3a8a;
        cursor: pointer;
    }

    .service-item:hover {
        background: #f0f4ff;
        transform: translateX(5px);
    }

    .service-item h4 {
        color: #1e3a8a;
        font-size: 14px;
        margin: 0;
        font-weight: 600;
        line-height: 1.4;
    }

    .guide-section {
        background: #f5f7ff;
        padding: 40px;
        border-radius: 8px;
        margin-bottom: 50px;
    }

    .guide-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .step-card {
        background: white;
        padding: 25px;
        border-radius: 6px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .step-number {
        background: #1e3a8a;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        margin: 0 auto 15px;
    }

    .step-card h4 {
        color: #1e3a8a;
        font-size: 15px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .step-card p {
        color: #666;
        font-size: 13px;
        line-height: 1.6;
        margin: 0;
    }

    .info-banner {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        padding: 30px;
        border-radius: 8px;
        margin-bottom: 50px;
    }

    .info-banner h3 {
        font-size: 20px;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .info-banner p {
        margin: 0;
        line-height: 1.7;
        opacity: 0.95;
    }

    .info-banner .btn-secondary {
        margin-top: 15px;
    }

    /* Applications Section */
    .applications-section {
        margin-bottom: 50px;
    }

    .applications-title {
        color: #1e3a8a;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 3px solid #1e3a8a;
    }

    .applications-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .app-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .app-card:hover {
        border-color: #1e3a8a;
        box-shadow: 0 12px 28px rgba(30, 58, 138, 0.2);
        transform: translateY(-8px);
    }

    .app-icon {
        width: 100px;
        height: 100px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
        transition: all 0.3s ease;
    }

    .app-card:hover .app-icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 8px 16px rgba(30, 58, 138, 0.15);
    }

    .app-icon img {
        width: 70px;
        height: 70px;
        object-fit: contain;
    }

    .app-name {
        font-size: 18px;
        font-weight: 700;
        color: #1e3a8a;
        margin-bottom: 10px;
    }

    .app-desc {
        font-size: 13px;
        color: #666;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 50px 25px;
        }

        .hero-section h1 {
            font-size: 32px;
        }

        .hero-section p {
            font-size: 16px;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }

        .section-title {
            font-size: 22px;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }

        .services-grid {
            grid-template-columns: 1fr 1fr;
        }

        .guide-steps {
            grid-template-columns: 1fr;
        }

        .applications-grid {
            grid-template-columns: 1fr;
        }

        .app-card {
            padding: 25px 15px;
        }

        .app-icon {
            width: 80px;
            height: 80px;
        }

        .app-icon img {
            width: 60px;
            height: 60px;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <h1>🎓 Selamat Datang di</h1>
    <p>Sistem Informasi Layanan Pendidikan Madrasah Kantor Kementerian Agama Kabupaten Nganjuk</p>
    <div class="hero-buttons">
        <a href="/list_layanan" class="btn btn-primary">Jelajahi Layanan</a>
        <a href="/informasi" class="btn btn-secondary">Lihat Pengumuman</a>
    </div>
</div>

<!-- Applications Section -->
<div class="applications-section">
    <h2 class="applications-title">🚀 Aplikasi Pendidikan Madrasah</h2>
    <div class="applications-grid">
        <!-- EMIS Card -->
        <a href="https://emis.kemenag.go.id/" target="_blank" class="app-card" style="text-decoration: none;">
            <div class="app-icon">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%231e3a8a'/%3E%3Ctext x='50' y='55' font-size='40' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='central'%3EE%3C/text%3E%3Crect x='10' y='15' width='30' height='20' fill='white' opacity='0.3'/%3E%3Crect x='60' y='15' width='30' height='20' fill='white' opacity='0.3'/%3E%3Crect x='10' y='65' width='30' height='20' fill='white' opacity='0.3'/%3E%3Crect x='60' y='65' width='30' height='20' fill='white' opacity='0.3'/%3E%3C/svg%3E" alt="EMIS">
            </div>
            <div class="app-name">EMIS</div>
            <div class="app-desc">Education Management Information System</div>
        </a>

        <!-- EMIS GTK Card -->
        <a href="https://emisgtk.kemenag.go.id/" target="_blank" style="text-decoration: none;">
        <div class="app-card" style="cursor: default;">
            <div class="app-icon">
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%2316a34a'/%3E%3Ctext x='50' y='55' font-size='40' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='central'%3EG%3C/text%3E%3Ccircle cx='30' cy='30' r='8' fill='white' opacity='0.3'/%3E%3Ccircle cx='70' cy='30' r='8' fill='white' opacity='0.3'/%3E%3Ccircle cx='50' cy='70' r='8' fill='white' opacity='0.3'/%3E%3Cline x1='30' y1='30' x2='50' y2='70' stroke='white' stroke-width='2' opacity='0.3'/%3E%3Cline x1='70' y1='30' x2='50' y2='70' stroke='white' stroke-width='2' opacity='0.3'/%3E%3C/svg%3E" alt="EMIS GTK">
            </div>
            <div class="app-name">EMIS GTK</div>
            <div class="app-desc">Education Management Information System untuk Guru dan Tenaga Kependidikan di bawah naungan Kementerian Agama</div>
        </div>
        </a>

        <!-- ERKAM Card -->
        <a href="https://frontend.erkam-v2.kemenag.go.id/" target="_blank" style="text-decoration: none;">
        <div class="app-card" style="cursor: default;">
            <div class="app-icon">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23dc2626'/%3E%3Ctext x='50' y='55' font-size='40' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='central'%3ER%3C/text%3E%3Cpath d='M30 25 L70 25 L70 55 Q50 75 30 55 Z' fill='white' opacity='0.3'/%3E%3Ccircle cx='50' cy='35' r='6' fill='white' opacity='0.5'/%3E%3C/svg%3E" alt="ERKAM">
            </div>
            <div class="app-name">ERKAM</div>
            <div class="app-desc">Elektronik Rencana Kerja dan Anggaran Madrasah</div>
        </div>
        </a>

        <!-- SIMSARPRAS Card -->
        <a href="https://appmadrasah.kemenag.go.id/simsarpras/" target="_blank" style="text-decoration: none;">
        <div class="app-card" style="cursor: default;">
            <div class="app-icon">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23f59e0b'/%3E%3Ctext x='50' y='55' font-size='40' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='central'%3ES%3C/text%3E%3Crect x='20' y='25' width='15' height='30' fill='white' opacity='0.3'/%3E%3Crect x='42' y='25' width='15' height='30' fill='white' opacity='0.3'/%3E%3Crect x='65' y='25' width='15' height='30' fill='white' opacity='0.3'/%3E%3C/svg%3E" alt="SIMSARPRAS">
            </div>
            <div class="app-name">SIMSARPRAS</div>
            <div class="app-desc">Sistem Informasi Sarana dan Prasarana Madrasah</div>
        </div>
        </a>

        <!-- IZOP MADRASAH Card -->
        <a href="https://ijopmadrasah.kemenag.go.id/" target="_blank" style="text-decoration: none;">
        <div class="app-card" style="cursor: default;">
            <div class="app-icon">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23a855f7'/%3E%3Ctext x='50' y='55' font-size='40' font-weight='bold' fill='white' text-anchor='middle' dominant-baseline='central'%3EI%3C/text%3E%3Crect x='25' y='20' width='50' height='35' fill='white' opacity='0.3' rx='3'/%3E%3Cline x1='30' y1='32' x2='70' y2='32' stroke='white' stroke-width='2' opacity='0.3'/%3E%3Cline x1='30' y1='42' x2='70' y2='42' stroke='white' stroke-width='2' opacity='0.3'/%3E%3C/svg%3E" alt="IZOP MADRASAH">
            </div>
            <div class="app-name">IZOP MADRASAH</div>
            <div class="app-desc">Izin Operasional Pendidikan Madrasah</div>
        </div>
        </a>
    </div>
</div>

<!-- Features Section -->
<div class="features-grid">
    <div class="feature-card">
        <div class="icon">⚡</div>
        <h3>Proses Cepat</h3>
        <p>Pengajuan permohonan dapat dilakukan secara online dengan proses yang efisien dan transparan</p>
    </div>
    <div class="feature-card">
        <div class="icon">🔒</div>
        <h3>Aman & Terpercaya</h3>
        <p>Data Anda dilindungi dengan sistem keamanan tingkat lanjut sesuai standar internasional</p>
    </div>
    <div class="feature-card">
        <div class="icon">📱</div>
        <h3>Mudah Diakses</h3>
        <p>Dapat diakses dari perangkat apa pun, kapan pun, di mana pun sesuai kebutuhan Anda</p>
    </div>
</div>

<!-- Info Banner -->
<div class="info-banner">
    <h3>📖 Tentang Sistem Informasi Layanan Pendidikan Madrasah</h3>
    <p>Merupakan Sistem informasi terpadu yang dirancang untuk memudahkan akses layanan pendidikan madrasah. Kami berkomitmen memberikan pelayanan terbaik dengan proses yang transparan, efisien, dan mudah diakses oleh semua pengguna.</p>
</div>

<!-- Guide Section -->
<div class="guide-section">
    <h2 class="section-title">🚀 4 Langkah Mudah untuk Mengajukan Permohonan Layanan</h2>
    
    <div class="guide-steps">
        <div class="step-card">
            <div class="step-number">1</div>
            <h4>Pilih Layanan</h4>
            <p>Telusuri daftar layanan yang tersedia sesuai kebutuhan Anda di menu Layanan</p>
        </div>
        <div class="step-card">
            <div class="step-number">2</div>
            <h4>Baca Persyaratan</h4>
            <p>Pahami semua persyaratan dan dokumen yang dibutuhkan untuk layanan pilihan</p>
        </div>  
        <div class="step-card">
            <div class="step-number">3</div>
            <h4>Upload Dokumen</h4>
            <p>Unggah semua dokumen pendukung dalam format PDF, DOC, atau JPG</p>
        </div>
        <div class="step-card">
            <div class="step-number">4</div>
            <h4>Tunggu Proses</h4>
            <p>Proses permohonan Anda dalam 7-14 hari kerja. Kami akan memberitahu hasilnya</p>
        </div>
    </div>
</div>
 
@endsection
