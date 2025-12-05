@extends('layouts.app')

@section('title', 'Detail Pengumuman - PENDMA')

@section('styles')
<style>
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

    .detail-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        padding: 30px 40px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .detail-image {
        width: 100%;
        max-width: 600px;
        height: auto;
        border-radius: 8px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .detail-slideshow {
        width: 100%;
        height: 500px;
        background: #f0f4ff;
        border-radius: 8px;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .slideshow-image-detail {
        width: 100%;
        height: 100%;
        object-fit: contain;
        opacity: 0;
        transition: opacity 0.7s ease-in-out;
        position: absolute;
        top: 0;
        left: 0;
        background: white;
    }

    .slideshow-image-detail.active {
        opacity: 1;
    }

    .slideshow-controls-detail {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 12px;
        align-items: center;
        background: rgba(0, 0, 0, 0.7);
        padding: 12px 16px;
        border-radius: 24px;
        z-index: 10;
        transition: all 0.3s ease;
    }

    .slideshow-controls-detail:hover {
        background: rgba(0, 0, 0, 0.9);
    }

    .slideshow-btn-detail {
        background: rgba(255, 255, 255, 0.9);
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-weight: bold;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
    }

    .slideshow-btn-detail:active {
        transform: scale(0.92);
    }

    .slideshow-btn-detail:hover {
        background: white;
        transform: scale(1.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
    }

    .slideshow-counter-detail {
        color: white;
        font-size: 14px;
        font-weight: 600;
        min-width: 50px;
        text-align: center;
    }

    .slideshow-dots-detail {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-top: 15px;
    }

    .dot-detail {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #d1d5db;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dot-detail:hover {
        background: #9ca3af;
        transform: scale(1.15);
    }

    .dot-detail.active {
        background: #1e3a8a;
        transform: scale(1.4);
        box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.2);
    }

    .autoplay-indicator-detail {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(30, 58, 138, 0.9);
        color: white;
        padding: 8px 14px;
        border-radius: 24px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        z-index: 9;
    }

    .autoplay-dot-detail {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        animation: blink 1s infinite;
    }

    .images-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .images-gallery img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .images-gallery img:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .detail-header h1 {
        font-size: 28px;
        margin: 0 0 15px 0;
        font-weight: 700;
        line-height: 1.4;
    }

    .detail-meta {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        font-size: 14px;
        opacity: 0.95;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 4px;
        margin-top: 10px;
        width: fit-content;
    }

    .category-berita {
        background: #bfdbfe;
        color: #1e40af;
    }

    .category-pengumuman {
        background: #fcd34d;
        color: #78350f;
    }

    .category-info {
        background: #d1d5db;
        color: #1f2937;
    }

    .detail-content {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 40px;
        margin-bottom: 30px;
        line-height: 1.8;
        color: #333;
        font-size: 15px;
    }

    .detail-content p {
        margin-bottom: 20px;
    }

    .detail-content p:last-child {
        margin-bottom: 0;
    }

    .detail-content h2 {
        color: #1e3a8a;
        font-size: 20px;
        margin: 30px 0 15px 0;
        font-weight: 700;
    }

    .detail-content h3 {
        color: #1e3a8a;
        font-size: 16px;
        margin: 20px 0 10px 0;
        font-weight: 700;
    }

    .detail-content ul {
        margin: 15px 0;
        padding-left: 20px;
    }

    .detail-content li {
        margin-bottom: 10px;
    }

    .detail-footer {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .footer-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .footer-item:last-child {
        border-bottom: none;
    }

    .footer-label {
        font-weight: 600;
        color: #1e3a8a;
        min-width: 150px;
    }

    .footer-value {
        color: #666;
        text-align: right;
    }

    .btn {
        display: inline-block;
        padding: 12px 24px;
        background: #1e3a8a;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        margin-right: 10px;
    }

    .btn:hover {
        background: #1e40af;
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #1f2937;
    }

    .btn-secondary:hover {
        background: #d1d5db;
    }

    @media (max-width: 768px) {
        .detail-header {
            padding: 20px 25px;
        }

        .detail-header h1 {
            font-size: 20px;
        }

        .detail-meta {
            flex-direction: column;
            gap: 10px;
        }

        .detail-content {
            padding: 20px;
        }

        .footer-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }

        .footer-value {
            text-align: left;
        }

        .btn {
            display: block;
            margin-bottom: 10px;
            text-align: center;
        }

        .detail-slideshow {
            height: 350px;
        }

        .slideshow-btn-detail {
            width: 32px;
            height: 32px;
            font-size: 16px;
        }

        .slideshow-counter-detail {
            font-size: 12px;
        }
    }
</style>
@endsection

@section('content')
<a href="{{ route('informasi') }}" class="back-link">← Kembali ke Pengumuman</a>

<div class="detail-header">
    <h1>{{ $pengumuman->judul }}</h1>
    <div class="detail-meta">
        <div class="meta-item">
            📅 {{ $pengumuman->tanggal_mulai->format('d F Y H:i') }}
        </div>
        @if($pengumuman->tanggal_selesai)
            <div class="meta-item">
                ⏰ Berlaku sampai: {{ $pengumuman->tanggal_selesai->format('d F Y H:i') }}
            </div>
        @else
            <div class="meta-item">
                ⏰ Tidak ada batas waktu
            </div>
        @endif
    </div>
    @if($pengumuman->kategori)
        @if($pengumuman->kategori === 'berita')
            <span class="category-badge category-berita">📰 Berita</span>
        @elseif($pengumuman->kategori === 'pengumuman')
            <span class="category-badge category-pengumuman">📢 Pengumuman</span>
        @else
            <span class="category-badge category-info">ℹ️ Informasi</span>
        @endif
    @endif
</div>

@if($pengumuman->gambar_pengumuman && count($pengumuman->gambar_pengumuman) > 0)
    <div class="detail-slideshow" data-autoplay="true" data-interval="4000">
        @if(count($pengumuman->gambar_pengumuman) > 1)
            <div class="autoplay-indicator-detail">
                <div class="autoplay-dot-detail"></div>
                Auto
            </div>
        @endif
        @foreach($pengumuman->gambar_pengumuman as $index => $gambar)
            <img src="{{ asset($gambar->gambar) }}" alt="{{ $pengumuman->judul }}" class="slideshow-image-detail {{ $index === 0 ? 'active' : '' }}">
        @endforeach
        @if(count($pengumuman->gambar_pengumuman) > 1)
            <div class="slideshow-controls-detail">
                <button class="slideshow-btn-detail prev-btn-detail" onclick="prevSlideDetail(this)">❮</button>
                <span class="slideshow-counter-detail"><span class="current-slide-detail">1</span>/<span class="total-slides-detail">{{ count($pengumuman->gambar_pengumuman) }}</span></span>
                <button class="slideshow-btn-detail next-btn-detail" onclick="nextSlideDetail(this)">❯</button>
            </div>
        @endif
    </div>
    @if(count($pengumuman->gambar_pengumuman) > 1)
        <div class="slideshow-dots-detail">
            @foreach($pengumuman->gambar_pengumuman as $index => $gambar)
                <div class="dot-detail {{ $index === 0 ? 'active' : '' }}" onclick="goToSlideDetail(this, {{ $index }})"></div>
            @endforeach
        </div>
    @endif
@endif

<div class="detail-content">
    {!! $pengumuman->isi !!}
</div>

<div class="detail-footer">
    <div class="footer-item">
        <span class="footer-label">Kategori</span>
        <span class="footer-value">
            @if($pengumuman->kategori === 'berita')
                📰 Berita
            @elseif($pengumuman->kategori === 'pengumuman')
                📢 Pengumuman
            @else
                ℹ️ Informasi
            @endif
        </span>
    </div>
    <div class="footer-item">
        <span class="footer-label">Status</span>
        <span class="footer-value">
            @if($pengumuman->is_active)
                <span style="color: #10b981; font-weight: 600;">✓ Aktif</span>
            @else
                <span style="color: #ef4444; font-weight: 600;">✗ Nonaktif</span>
            @endif
        </span>
    </div>
</div>

<div style="display: flex; gap: 10px; flex-wrap: wrap;">
    <a href="{{ route('informasi') }}" class="btn btn-secondary">← Kembali ke Daftar</a>
    <a href="/" class="btn btn-secondary">🏠 Ke Beranda</a>
</div>

<script>
    function nextSlideDetail(btn) {
        const slideshow = btn.closest('.slideshow-controls-detail').closest('.detail-slideshow');
        advanceSlideDetail(slideshow, 1);
        resetAutoplayDetail();
    }

    function prevSlideDetail(btn) {
        const slideshow = btn.closest('.slideshow-controls-detail').closest('.detail-slideshow');
        advanceSlideDetail(slideshow, -1);
        resetAutoplayDetail();
    }

    function goToSlideDetail(dot, index) {
        const dotsContainer = dot.parentElement;
        const slideshow = dotsContainer.previousElementSibling;
        const images = slideshow.querySelectorAll('.slideshow-image-detail');
        const currentActive = slideshow.querySelector('.slideshow-image-detail.active');
        
        currentActive.classList.remove('active');
        images[index].classList.add('active');
        
        updateCounterDetail(slideshow, index);
        updateDotsDetail(dotsContainer, index);
        resetAutoplayDetail();
    }

    function updateCounterDetail(slideshow, index) {
        const counter = slideshow.querySelector('.current-slide-detail');
        if (counter) {
            counter.textContent = index + 1;
        }
    }

    function updateDotsDetail(container, index) {
        const dotsContainer = container.querySelector('.slideshow-dots-detail');
        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('.dot-detail');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }
    }

    let detailAutoplayInterval;

    function startAutoplayDetail() {
        const slideshow = document.querySelector('.detail-slideshow');
        if (!slideshow || slideshow.dataset.autoplay !== 'true') return;
        
        const interval = parseInt(slideshow.dataset.interval) || 4000;
        detailAutoplayInterval = setInterval(() => {
            advanceSlideDetail(slideshow, 1);
        }, interval);
    }

    function resetAutoplayDetail() {
        clearInterval(detailAutoplayInterval);
        startAutoplayDetail();
    }

    function advanceSlideDetail(slideshow, direction) {
        const images = slideshow.querySelectorAll('.slideshow-image-detail');
        const currentActive = slideshow.querySelector('.slideshow-image-detail.active');
        let currentIndex = Array.from(images).indexOf(currentActive);
        let nextIndex = (currentIndex + direction + images.length) % images.length;
        
        // Remove active from current image (opacity: 0)
        images[currentIndex].classList.remove('active');
        
        // Small delay to ensure browser processes the style change before adding to next
        setTimeout(() => {
            images[nextIndex].classList.add('active');
        }, 10);
        
        updateCounterDetail(slideshow, nextIndex);
        updateDotsDetail(slideshow.parentElement, nextIndex);
    }

    // Start autoplay when page loads
    document.addEventListener('DOMContentLoaded', startAutoplayDetail);
</script>

@endsection
