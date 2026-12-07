<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Arsip Berita & Kegiatan — SMKN 1 Binong</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.jpg.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <style>
    .archive-hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      color: #fff;
      padding: 120px 0 60px;
      position: relative;
      overflow: hidden;
    }
    .archive-hero h1 { font-size: clamp(1.8rem, 4vw, 2.6rem); margin: 10px 0 12px; }
    .archive-hero p { color: #cbd5e1; max-width: 620px; font-size: 0.98rem; }

    .filter-bar {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 20px;
      margin-top: -32px;
      position: relative;
      z-index: 10;
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      align-items: center;
    }
    .filter-bar input[type="text"] {
      flex: 1;
      min-width: 220px;
      padding: 11px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      font-size: 0.92rem;
      font-family: inherit;
    }
    .filter-bar select {
      padding: 11px 14px;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      font-size: 0.92rem;
      font-family: inherit;
      background: #fff;
      min-width: 170px;
    }
    .filter-bar input:focus, .filter-bar select:focus {
      outline: none;
      border-color: #c8102e;
    }
    .btn-reset-filter {
      padding: 11px 16px;
      border-radius: 10px;
      background: #f1f5f9;
      color: #475569;
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
    }
    .btn-reset-filter:hover { background: #e2e8f0; color: #0f172a; }

    .pagination-wrap {
      margin-top: 44px;
      display: flex;
      justify-content: center;
      gap: 8px;
      flex-wrap: wrap;
    }
    .page-btn {
      padding: 9px 15px;
      border-radius: 10px;
      border: 1px solid #e2e8f0;
      background: #fff;
      color: #334155;
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
    }
    .page-btn.active {
      background: #c8102e;
      color: #fff;
      border-color: #c8102e;
    }
    .page-btn.disabled {
      opacity: 0.45;
      pointer-events: none;
    }
  </style>
</head>
<body style="background: #fafafa;">

<header id="siteHeader">
  <div class="navbar">
    <a href="{{ url('/') }}" class="brand">
      <div class="brand-mark">
        <img src="{{ asset('assets/logo.jpg.png') }}" alt="Logo SMKN 1 Binong">
      </div>
      <div class="brand-text">
        <span class="name">SMKN 1 Binong</span>
        <span class="tag">Sekolah Kejuruan Unggul</span>
      </div>
    </a>

    <nav class="nav-menu" id="navMenu">
      <a href="{{ url('/#home') }}" class="nav-link">Home</a>
      <a href="{{ url('/#profil') }}" class="nav-link">Profil</a>
      <a href="{{ url('/#jurusan') }}" class="nav-link">Jurusan</a>
      <a href="{{ route('berita.index') }}" class="nav-link" style="color: #c8102e;">Berita</a>
      <a href="{{ url('/#faq') }}" class="nav-link">FAQ</a>
      <a href="{{ url('/#kontak') }}" class="nav-link">Kontak</a>
      <a href="{{ url('/#kontak') }}" class="nav-link cta-link">Daftar Sekarang</a>
    </nav>
  </div>
</header>

<section class="archive-hero">
  <div class="blueprint-bg" style="opacity: 0.14;"></div>
  <div class="container" style="position: relative; z-index: 2;">
    <a href="{{ url('/#berita') }}" style="display: inline-block; color: #fca5a5; text-decoration: none; font-size: 0.86rem; font-weight: 600; margin-bottom: 12px;">
      ← Kembali ke Beranda
    </a>
    <div class="eyebrow">Publikasi &amp; Informasi</div>
    <h1>Semua Berita &amp; Kegiatan</h1>
    <p>Kumpulan informasi resmi, prestasi siswa, pengumuman akademik, dan dokumentasi kegiatan SMKN 1 Binong.</p>
  </div>
</section>

<main style="padding-bottom: 80px;">
  <div class="container">
    <!-- FORM PENCARIAN & FILTER KATEGORI -->
    <form action="{{ route('berita.index') }}" method="GET" class="filter-bar">
      <input
        type="text"
        name="cari"
        value="{{ request('cari') }}"
        placeholder="Cari judul atau isi berita...">

      <select name="kategori">
        <option value="semua">Semua Kategori</option>
        @foreach($kategoris as $kat)
          <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
            {{ $kat }}
          </option>
        @endforeach
      </select>

      <button type="submit" class="btn btn-primary" style="padding: 11px 20px; cursor: pointer;">
        Cari Berita
      </button>

      @if(request()->filled('cari') || (request()->filled('kategori') && request('kategori') !== 'semua'))
        <a href="{{ route('berita.index') }}" class="btn-reset-filter">Reset</a>
      @endif
    </form>

    <!-- INFO HASIL -->
    <div style="margin: 28px 0 20px; font-size: 0.88rem; color: #64748b;">
      Menampilkan <strong>{{ $beritas->count() }}</strong> dari <strong>{{ $beritas->total() }}</strong> berita
      @if(request('cari')) untuk kata kunci "<strong>{{ request('cari') }}</strong>" @endif
      @if(request('kategori') && request('kategori') !== 'semua') pada kategori <strong>{{ request('kategori') }}</strong> @endif
    </div>

    <!-- GRID DAFTAR BERITA -->
    @if($beritas->isNotEmpty())
      <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;">
        @foreach($beritas as $berita)
          <article style="background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column;">
            <img
              src="{{ $berita->gambar ? asset('storage/' . $berita->gambar) : asset('assets/logo.jpg.png') }}"
              alt="{{ $berita->judul }}"
              style="width: 100%; height: 230px; object-fit: contain; background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
            <div style="padding: 22px; flex: 1; display: flex; flex-direction: column;">
              <div style="display: flex; justify-content: space-between; font-size: 0.78rem; color: #64748b; margin-bottom: 10px;">
                <span style="color: #c8102e; font-weight: 600;">{{ $berita->kategori }}</span>
                <span>{{ ($berita->jadwal_tayang ?? $berita->created_at)->format('d M Y') }}</span>
              </div>
              <h3 style="font-size: 1.12rem; line-height: 1.4; margin-bottom: 10px;">
                <a href="{{ route('berita.show', $berita->slug) }}" style="text-decoration: none; color: inherit;">
                  {{ $berita->judul }}
                </a>
              </h3>
              <p style="font-size: 0.9rem; color: #52525b; margin-bottom: 18px; flex: 1;">
                {{ \Illuminate\Support\Str::limit($berita->isi, 115) }}
              </p>
              <a href="{{ route('berita.show', $berita->slug) }}" style="text-decoration: none; color: #c8102e; font-weight: 600; font-size: 0.9rem;">
                Baca Selengkapnya &rarr;
              </a>
            </div>
          </article>
        @endforeach
      </div>

      <!-- PAGINATION -->
      @if($beritas->hasPages())
        <div class="pagination-wrap">
          @if($beritas->onFirstPage())
            <span class="page-btn disabled">← Sebelumnya</span>
          @else
            <a href="{{ $beritas->previousPageUrl() }}" class="page-btn">← Sebelumnya</a>
          @endif

          @foreach($beritas->getUrlRange(1, $beritas->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-btn {{ $page == $beritas->currentPage() ? 'active' : '' }}">
              {{ $page }}
            </a>
          @endforeach

          @if($beritas->hasMorePages())
            <a href="{{ $beritas->nextPageUrl() }}" class="page-btn">Selanjutnya →</a>
          @else
            <span class="page-btn disabled">Selanjutnya →</span>
          @endif
        </div>
      @endif
    @else
      <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 48px 24px; text-align: center; color: #64748b;">
        <p style="font-size: 1rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Berita tidak ditemukan</p>
        <p style="font-size: 0.88rem;">Coba gunakan kata kunci lain atau pilih kategori "Semua Kategori".</p>
      </div>
    @endif
  </div>
</main>

<footer>
  <div class="container footer-row">
    <div>© {{ date('Y') }} SMKN 1 Binong. Seluruh hak cipta dilindungi.</div>
    <div class="mono">Terakreditasi A · Kabupaten Subang</div>
  </div>
</footer>

</body>
</html>