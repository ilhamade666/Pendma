@extends('layouts.app')

@section('title', $layanan->nama . ' - PENDMA')

@section('styles')
<style>
    .detail-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        padding: 40px;
        border-radius: 8px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .detail-header h1 {
        font-size: 32px;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .detail-header p {
        font-size: 16px;
        opacity: 0.95;
        line-height: 1.6;
    }

    .detail-main {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .detail-main h2 {
        color: #1e3a8a;
        font-size: 24px;
        margin-bottom: 15px;
        border-bottom: 2px solid #1e3a8a;
        padding-bottom: 10px;
    }

    .detail-main p {
        color: #666;
        line-height: 1.8;
        margin-bottom: 20px;
        font-size: 15px;
    }

    .section-title {
        color: #1e3a8a;
        font-size: 18px;
        font-weight: 600;
        margin-top: 25px;
        margin-bottom: 15px;
    }

    .info-box {
        background: #f9f9f9;
        border-left: 4px solid #1e3a8a;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 4px;
        color: #666;
        line-height: 1.8;
    }

    .info-box h4 {
        color: #1e3a8a;
        margin-top: 0;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .info-box ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-box li {
        padding: 8px 0;
        padding-left: 25px;
        position: relative;
    }

    .info-box li:before {
        content: "✓";
        position: absolute;
        left: 0;
        color: #1e3a8a;
        font-weight: bold;
    }

    .back-link {
        display: inline-block;
        color: #1e3a8a;
        text-decoration: none;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .action-button {
        display: inline-block;
        background-color: #1e3a8a;
        color: white;
        padding: 12px 30px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 20px;
        margin-right: 10px;
    }

    .action-button:hover {
        background-color: #1a2f5c;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 20px;
    }

    .info-grid-item {
        background: linear-gradient(135deg, #f0f4ff 0%, #f9faff 100%);
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 15px;
        text-align: center;
    }

    .info-grid-item-label {
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .info-grid-item-value {
        font-size: 14px;
        color: #1e3a8a;
        font-weight: 600;
    }

    .ck-editor__editable_inline {
        min-height: 200px;
    }

    /* CKEditor content styling */
    .info-box p, 
    .info-box ol,
    .info-box ul {
        margin-bottom: 10px;
    }

    .info-box ol li,
    .info-box ul li {
        margin-bottom: 8px;
    }

    @media (max-width: 768px) {
        .detail-header h1 {
            font-size: 24px;
        }

        .detail-header {
            padding: 25px;
        }

        .detail-main {
            padding: 20px;
        }

        .action-button {
            display: block;
            margin-bottom: 10px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<a href="/list_layanan" class="back-link">← Kembali ke Daftar Layanan</a>

<div class="detail-header">
    <h1>{{ $layanan->nama }}</h1>
    <p>{{ strip_tags($layanan->deskripsi) }}</p>
</div>

<div class="detail-main">
    <h2>📋 Informasi Lengkap Layanan</h2>
    
    <p>{!! $layanan->deskripsi !!}</p>

    @if($layanan->persyaratan)
        <h3 class="section-title">✓ Persyaratan Permohonan</h3>
        <div class="info-box">
            {!! $layanan->persyaratan !!}
        </div>
    @endif

    @if($layanan->cara_mengurus)
        <h3 class="section-title">📝 Tata Cara Pengajuan</h3>
        <div class="info-box">
            {!! $layanan->cara_mengurus !!}
        </div>
    @endif

    <!-- Info Grid -->
    <div style="margin-top: 40px;">
        <h3 class="section-title">ℹ️ Detail Tambahan</h3>
        <div class="info-grid">
            @if($layanan->biaya)
                <div class="info-grid-item">
                    <div class="info-grid-item-label">💰 Biaya Layanan</div>
                    <div class="info-grid-item-value">{{ $layanan->biaya ?? 'Gratis' }}</div>
                </div>
            @endif
            
            @if($layanan->waktu_penyelesaian)
                <div class="info-grid-item">
                    <div class="info-grid-item-label">⏱️ Waktu Penyelesaian</div>
                    <div class="info-grid-item-value">{{ $layanan->waktu_penyelesaian }}</div>
                </div>
            @endif
            
            @if($layanan->kontak)
                <div class="info-grid-item">
                    <div class="info-grid-item-label">📞 Kontak</div>
                    <div class="info-grid-item-value">{{ $layanan->kontak }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
