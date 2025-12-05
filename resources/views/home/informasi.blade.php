@extends('layouts.app')

@section('title', 'Pengumuman - PENDMA')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        color: white;
        padding: 30px 40px;
        border-radius: 8px;
        margin-bottom: 30px;
    }

    .page-header h1 {
        font-size: 32px;
        margin: 0 0 10px 0;
        font-weight: 700;
    }

    .page-header p {
        margin: 0;
        opacity: 0.95;
        font-size: 15px;
    }

    .search-box {
        margin-bottom: 30px;
    }

    .search-box input {
        width: 100%;
        max-width: 400px;
        padding: 12px 15px;
        border: 2px solid #e5e7eb;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: #1e3a8a;
    }

    .announcements-container {
        display: grid;
        gap: 20px;
    }

    .announcement-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        flex-direction: column;
    }

    .announcement-card:hover {
        border-color: #1e3a8a;
        box-shadow: 0 12px 28px rgba(30, 58, 138, 0.2);
        transform: translateY(-4px);
    }

    .announcement-image {
        width: 100%;
        height: auto;
        object-fit: cover;
        background: #f0f4ff;
    }

    .images-slideshow {
        width: 100%;
        height: 300px;
        background: #f0f4ff;
        border-radius: 6px;
        overflow: hidden;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slideshow-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.6s ease-in-out;
        position: absolute;
        top: 0;
        left: 0;
    }

    .slideshow-image.active {
        opacity: 1;
    }

    .slideshow-controls {
        position: absolute;
        bottom: 15px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        align-items: center;
        background: rgba(0, 0, 0, 0.6);
        padding: 8px 12px;
        border-radius: 20px;
        z-index: 10;
        transition: all 0.3s ease;
    }

    .slideshow-controls:hover {
        background: rgba(0, 0, 0, 0.8);
    }

    .slideshow-btn {
        background: rgba(255, 255, 255, 0.8);
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-weight: bold;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .slideshow-btn:active {
        transform: scale(0.95);
    }

    .slideshow-btn:hover {
        background: white;
        transform: scale(1.15);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .slideshow-counter {
        color: white;
        font-size: 12px;
        font-weight: 600;
        min-width: 40px;
        text-align: center;
    }

    .slideshow-dots {
        display: flex;
        gap: 6px;
        justify-content: center;
        margin-top: 12px;
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #d1d5db;
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .dot:hover {
        background: #9ca3af;
        transform: scale(1.1);
    }

    .dot.active {
        background: #1e3a8a;
        transform: scale(1.3);
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.2);
    }

    .autoplay-indicator {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(30, 58, 138, 0.8);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        z-index: 10;
    }

    .autoplay-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10b981;
        animation: blink 1s infinite;
    }

    @keyframes blink {
        0%, 49%, 100% { opacity: 1; }
        50%, 99% { opacity: 0.5; }
    }

    .announcement-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .announcement-title {
        color: #1e3a8a;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        flex: 1;
        min-width: 200px;
    }

    .announcement-date {
        background: #f0f4ff;
        color: #1e3a8a;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .announcement-content {
        color: #666;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .announcement-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid #e5e7eb;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: auto;
    }

    .announcement-author {
        color: #999;
        font-size: 12px;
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

    .no-results {
        text-align: center;
        padding: 40px;
        color: #999;
        background: white;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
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

        .page-header {
            padding: 20px 25px;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .announcement-header {
            flex-direction: column;
        }

        .announcement-date {
            align-self: flex-start;
        }

        .search-box input {
            max-width: 100%;
        }

        .announcement-image {
            height: 150px;
        }

        .images-slideshow {
            height: 250px;
        }

        .slideshow-btn {
            width: 28px;
            height: 28px;
            font-size: 14px;
        }

        .slideshow-counter {
            font-size: 11px;
        }
</style>
@endsection

@section('content')
<a href="/" class="back-link">← Kembali ke Beranda</a>

<div class="page-header">
    <h1>📢 Pengumuman</h1>
    <p>Informasi dan berita terbaru dari Kementerian Agama tentang Layanan Pendidikan Madrasah</p>
</div>

<div class="search-box">
    <input type="text" id="searchInput" placeholder="🔍 Cari pengumuman...">
</div>

<div class="announcements-container" id="announcementsView">
    @forelse($announcements as $announcement)
        <a href="{{ route('pengumuman.detail', $announcement->id) }}" class="announcement-card" style="text-decoration: none; color: inherit; display: block;" data-title="{{ strtolower($announcement->judul) }}">
            @if($announcement->gambar_pengumuman && count($announcement->gambar_pengumuman) > 0)
                <div class="images-slideshow" data-announcement="{{ $announcement->id }}" data-autoplay="true" data-interval="4000">
                    @if(count($announcement->gambar_pengumuman) > 1)
                        <div class="autoplay-indicator">
                            <div class="autoplay-dot"></div>
                            Auto
                        </div>
                    @endif
                    @foreach($announcement->gambar_pengumuman as $index => $gambar)
                        <img src="{{ asset($gambar->gambar) }}" alt="{{ $announcement->judul }}" class="slideshow-image {{ $index === 0 ? 'active' : '' }}">
                    @endforeach
                    @if(count($announcement->gambar_pengumuman) > 1)
                        <div class="slideshow-controls">
                            <button class="slideshow-btn prev-btn" onclick="prevSlide(this)">❮</button>
                            <span class="slideshow-counter"><span class="current-slide">1</span>/<span class="total-slides">{{ count($announcement->gambar_pengumuman) }}</span></span>
                            <button class="slideshow-btn next-btn" onclick="nextSlide(this)">❯</button>
                        </div>
                    @endif
                </div>
                @if(count($announcement->gambar_pengumuman) > 1)
                    <div class="slideshow-dots">
                        @foreach($announcement->gambar_pengumuman as $index => $gambar)
                            <div class="dot {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide(this, {{ $index }})"></div>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="images-slideshow" style="background: #f0f4ff; color: #9ca3af; font-size: 14px;">
                    📷 Tidak ada gambar
                </div>
            @endif
            <div class="announcement-body" style="padding-top: 15px;">
                <div class="announcement-header">
                    <div style="flex: 1;">
                        <h3 class="announcement-title">{{ $announcement->judul }}</h3>
                        @if($announcement->kategori)
                            <span style="display: inline-block; margin-top: 8px; font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 3px;
                                @if($announcement->kategori === 'berita') background: #bfdbfe; color: #1e40af;
                                @elseif($announcement->kategori === 'pengumuman') background: #fcd34d; color: #78350f;
                                @else background: #d1d5db; color: #1f2937; @endif">
                                @if($announcement->kategori === 'berita') 📰 Berita
                                @elseif($announcement->kategori === 'pengumuman') 📢 Pengumuman
                                @else ℹ️ Info @endif
                            </span>
                        @endif
                    </div>
                    <span class="announcement-date">{{ $announcement->tanggal_mulai->format('d M Y H:i') }}</span>
                </div>
                <p class="announcement-content">{{ \Str::limit(strip_tags($announcement->isi), 150) }}</p>
                <div class="announcement-footer">
                    <span class="announcement-author">📌 Klik untuk baca selengkapnya</span>
                </div>
            </div>
        </a>
    @empty
        <div class="no-results" style="grid-column: 1 / -1;">
            <p>Tidak ada pengumuman yang tersedia</p>
        </div>
    @endforelse
</div>

<script>
    const slideshows = {};

    function nextSlide(btn) {
        const slideshow = btn.closest('.slideshow-controls').closest('.images-slideshow');
        const announcementId = slideshow.dataset.announcement;
        advanceSlide(slideshow, 1);
        resetAutoplay(announcementId);
    }

    function prevSlide(btn) {
        const slideshow = btn.closest('.slideshow-controls').closest('.images-slideshow');
        const announcementId = slideshow.dataset.announcement;
        advanceSlide(slideshow, -1);
        resetAutoplay(announcementId);
    }

    function goToSlide(dot, index) {
        const dotsContainer = dot.parentElement;
        const slideshow = dotsContainer.previousElementSibling;
        const announcementId = slideshow.dataset.announcement;
        const images = slideshow.querySelectorAll('.slideshow-image');
        const currentActive = slideshow.querySelector('.slideshow-image.active');
        
        currentActive.classList.remove('active');
        images[index].classList.add('active');
        
        updateCounter(slideshow, index);
        updateDots(dotsContainer, index);
        resetAutoplay(announcementId);
    }

    function advanceSlide(slideshow, direction) {
        const images = slideshow.querySelectorAll('.slideshow-image');
        const currentActive = slideshow.querySelector('.slideshow-image.active');
        let currentIndex = Array.from(images).indexOf(currentActive);
        let nextIndex = (currentIndex + direction + images.length) % images.length;
        
        // Remove active from current image (opacity: 0)
        images[currentIndex].classList.remove('active');
        
        // Small delay to ensure browser processes the style change before adding to next
        setTimeout(() => {
            images[nextIndex].classList.add('active');
        }, 10);
        
        updateCounter(slideshow, nextIndex);
        updateDots(slideshow.parentElement, nextIndex);
    }

    function updateCounter(slideshow, index) {
        const counter = slideshow.querySelector('.current-slide');
        if (counter) {
            counter.textContent = index + 1;
        }
    }

    function updateDots(announcementBody, index) {
        const dotsContainer = announcementBody.querySelector('.slideshow-dots');
        if (dotsContainer) {
            const dots = dotsContainer.querySelectorAll('.dot');
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }
    }

    function startAutoplay(announcementId) {
        const slideshow = document.querySelector(`.images-slideshow[data-announcement="${announcementId}"]`);
        if (!slideshow || slideshow.dataset.autoplay !== 'true') return;
        
        const interval = parseInt(slideshow.dataset.interval) || 4000;
        slideshows[announcementId] = setInterval(() => {
            advanceSlide(slideshow, 1);
        }, interval);
    }

    function resetAutoplay(announcementId) {
        clearInterval(slideshows[announcementId]);
        startAutoplay(announcementId);
    }

    // Initialize all slideshows
    document.querySelectorAll('.images-slideshow').forEach(slideshow => {
        const announcementId = slideshow.dataset.announcement;
        if (slideshow.dataset.autoplay === 'true') {
            startAutoplay(announcementId);
        }
    });

    const searchInput = document.getElementById('searchInput');
    
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const cards = document.querySelectorAll('#announcementsView .announcement-card');
        
        cards.forEach(card => {
            const title = card.dataset.title;
            if (title.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endsection
