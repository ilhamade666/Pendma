@extends('layouts.app')

@section('title', 'Daftar Layanan - PENDMA')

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

    .controls-section {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
        align-items: center;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
    }

    .search-box input {
        width: 100%;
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

    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .service-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 25px;
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }

    .service-card:hover {
        border-color: #1e3a8a;
        box-shadow: 0 8px 20px rgba(30, 58, 138, 0.15);
        transform: translateY(-3px);
    }

    .service-card-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
    }

    .service-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        flex-shrink: 0;
    }

    .service-card-title {
        color: #1e3a8a;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        line-height: 1.4;
        flex: 1;
    }

    .service-card-desc {
        color: #666;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .service-card-footer {
        display: flex;
        gap: 10px;
        margin-top: auto;
    }

    .card-btn {
        flex: 1;
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
    }

    .card-btn-primary {
        background: #1e3a8a;
        color: white;
    }

    .card-btn-primary:hover {
        opacity: 0.9;
    }

    .card-btn-secondary {
        background: #059669;
        color: white;
    }

    .card-btn-secondary:hover {
        opacity: 0.9;
    }

    .no-results {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .no-results-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .no-results p {
        margin: 0;
        font-size: 15px;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 20px 25px;
        }

        .page-header h1 {
            font-size: 24px;
        }

        .controls-section {
            flex-direction: column;
        }

        .search-box {
            min-width: 100%;
        }

        .services-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h1>📋 Layanan Pendidikan Madrasah</h1>
    <p>Daftar lengkap layanan yang kami sediakan untuk mendukung penyelenggaraan pendidikan madrasah</p>
</div>

<!-- Controls -->
<div class="controls-section">
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="🔍 Cari layanan...">
    </div>
</div>

<!-- Services View -->
<div class="services-grid" id="servicesView">
    @if(count($layanan) == 0)
        <div class="no-results" style="grid-column: 1 / -1;">
            <div class="no-results-icon">📦</div>
            <p>Tidak ada layanan yang tersedia</p>
        </div>
    @else
        @foreach($layanan as $item)
            <div class="service-card" data-name="{{ strtolower($item->nama) }}">
                <div class="service-card-header">
                    <div class="service-icon">📋</div>
                    <h3 class="service-card-title">{{ $item->nama }}</h3>
                </div>
                <p class="service-card-desc">{{ Str::limit(strip_tags($item->deskripsi), 100, '...') }}</p>
                <div class="service-card-footer">
                    <a href="{{ route('layanan.detail', $item->id) }}" class="card-btn card-btn-primary">
                        📖 Lihat Detail
                    </a>
                </div>
            </div>
        @endforeach
    @endif
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        // Filter grid view
        const gridCards = document.querySelectorAll('#servicesView .service-card');
        gridCards.forEach(card => {
            const name = card.dataset.name;
            if (name.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endsection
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

    .controls-section {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        flex-wrap: wrap;
        align-items: center;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
    }

    .search-box input {
        width: 100%;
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

    .view-toggle {
        display: none;
    }

    .toggle-btn {
        padding: 10px 15px;
        border: 2px solid #e5e7eb;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.3s ease;
        color: #666;
    }

    .toggle-btn.active {
        background: #1e3a8a;
        color: white;
        border-color: #1e3a8a;
    }

    .toggle-btn:hover {
        border-color: #1e3a8a;
    }

    /* Grid View */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .service-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        padding: 25px;
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
    }

    .service-card:hover {
        border-color: #1e3a8a;
        box-shadow: 0 8px 20px rgba(30, 58, 138, 0.15);
        transform: translateY(-3px);
    }

    .service-card-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
    }

    .service-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        flex-shrink: 0;
    }

    .service-card-title {
        color: #1e3a8a;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        line-height: 1.4;
        flex: 1;
    }

    .service-card-desc {
        color: #666;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 15px;
        flex-grow: 1;
    }

    .service-card-footer {
        display: flex;
        gap: 10px;
        margin-top: auto;
    }

    .card-btn {
        flex: 1;
        padding: 8px 12px;
        border: none;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
    }

    .card-btn-primary {
        background: #1e3a8a;
        color: white;
    }

    .card-btn-primary:hover {
        background: #1e3a8a;
        opacity: 0.9;
    }

    .card-btn-secondary {
        background: #f0f4ff;
        color: #1e3a8a;
        border: 1px solid #1e3a8a;
    }

    .card-btn-secondary:hover {
        background: #1e3a8a;
        color: white;
    }

    /* List View */
