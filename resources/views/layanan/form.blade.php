@extends('layouts.app')

@section('title', 'Formulir - ' . $layanan->nama . ' - PENDMA')

@section('styles')
<style>
    .form-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        padding: 40px;
        border-radius: 8px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .form-header h1 {
        font-size: 28px;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .form-header p {
        font-size: 15px;
        opacity: 0.95;
        margin: 0;
    }

    .form-container {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        max-width: 700px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #333;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        outline: none;
        border-color: #1e3a8a;
        box-shadow: 0 0 5px rgba(30, 58, 138, 0.3);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-group small {
        display: block;
        color: #999;
        margin-top: 5px;
        font-size: 12px;
    }

    .form-group.has-error input,
    .form-group.has-error textarea,
    .form-group.has-error select {
        border-color: #c62828;
        background-color: #fff5f5;
    }

    .form-group.has-error input:focus,
    .form-group.has-error textarea:focus,
    .form-group.has-error select:focus {
        box-shadow: 0 0 5px rgba(198, 40, 40, 0.3);
        border-color: #c62828;
    }

    .form-error {
        color: #c62828;
        font-size: 12px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .form-error::before {
        content: "⚠ ";
        font-weight: bold;
    }

    .form-group label .required {
        color: #c62828;
        margin-left: 3px;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background-color: #1e3a8a;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background-color: #1a2f5c;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .error-message {
        background-color: #ffebee;
        color: #c62828;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 15px;
        font-size: 13px;
        border-left: 4px solid #c62828;
    }

    .error-message ul {
        margin: 5px 0 0 20px;
        padding: 0;
    }

    .error-message li {
        margin-bottom: 5px;
    }

    .success-message {
        background-color: #e8f5e9;
        color: #2e7d32;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 15px;
        font-size: 13px;
        border-left: 4px solid #2e7d32;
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

    .info-box {
        background-color: #e3f2fd;
        border-left: 4px solid #1e3a8a;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
    }

    .info-box p {
        color: #1e3a8a;
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .form-header h1 {
            font-size: 22px;
        }

        .form-header {
            padding: 25px;
        }

        .form-container {
            padding: 20px;
        }
    }
</style>
@endsection

@section('content')
<a href="{{ route('layanan.detail', $layanan->id) }}" class="back-link">← Kembali ke Detail Layanan</a>

<div class="form-header">
    <h1>📝 Formulir {{ $layanan->nama }}</h1>
    <p>Silakan isi formulir di bawah dengan data yang benar dan lengkap</p>
</div>

<div class="form-container">
    @if ($errors->any())
    <div class="error-message">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if (session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
    @endif

    <div class="info-box">
        <p>✓ Semua field bertanda (*) wajib diisi dengan benar dan lengkap untuk proses permohonan.</p>
    </div>

    {{-- Include form berdasarkan ID layanan --}}
    <form action="{{ route('layanan.submit', $layanan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap <span class="required">*</span></label>
            <input type="text" name="nama" value="{{ old('nama') }}" required>
            @error('nama') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Email <span class="required">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nomor Telepon <span class="required">*</span></label>
            <input type="tel" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required>
            @error('nomor_telepon') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nama Institusi / Madrasah <span class="required">*</span></label>
            <input type="text" name="institusi" value="{{ old('institusi') }}" required>
            @error('institusi') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Keterangan / Deskripsi Permohonan</label>
            <textarea name="keterangan" rows="5">{{ old('keterangan') }}</textarea>
            @error('keterangan') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Dokumen Pendukung (PDF, DOC, DOCX, JPG, PNG - Max 5MB)</label>
            <input type="file" name="dokumen" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            @error('dokumen') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn-submit">✓ Kirim Permohonan</button>
    </form>
</div>
@endsection
