<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Guru & Tenaga Pendidik — SMKN 1 Binong</title>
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
      min-width: 200px;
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
      <a href="{{ url('/#profil') }}" class="nav-link" style="color: #c8102e;">Profil</a>
      <a href="{{ url('/#jurusan') }}" class="nav-link">Jurusan</a>
      <a href="{{ route('berita.index') }}" class="nav-link">Berita</a>
      <a href="{{ url('/#faq') }}" class="nav-link">FAQ</a>
      <a href="{{ url('/#kontak') }}" class="nav-link">Kontak</a>
      <a href="{{ url('/#kontak') }}" class="nav-link cta-link">Daftar Sekarang</a>
    </nav>
  </div>
</header>

<section class="archive-hero">
  <div class="blueprint-bg" style="opacity: 0.14;"></div>
  <div class="container" style="position: relative; z-index: 2;">
    <a href="{{ url('/#profil') }}" style="display: inline-block; color: #fca5a5; text-decoration: none; font-size: 0.86rem; font-weight: 600; margin-bottom: 12px;">
      ← Kembali ke Profil Sekolah
    </a>
    <div class="eyebrow">Tentang Kami · Tenaga Pendidik</div>
    <h1>Daftar Guru &amp; Tenaga Pendidik</h1>
    <p>Pendidik profesional yang membimbing siswa secara akademik maupun praktik kejuruan di SMKN 1 Binong.</p>
  </div>
</section>

<main style="padding-bottom: 80px;">
  <div class="container">
    <!-- FORM PENCARIAN & FILTER MAPEL -->
    <form action="{{ route('guru.index') }}" method="GET" class="filter-bar">
      <input
        type="text"
        name="cari"
        value="{{ request('cari') }}"
        placeholder="Cari nama guru, NIP, atau mata pelajaran...">

      <select name="mapel">
        <option value="semua">Semua Mata Pelajaran</option>
        @foreach($mapels as $m)
          <option value="{{ $m }}" {{ request('mapel') == $m ? 'selected' : '' }}>
            {{ $m }}
          </option>
        @endforeach
      </select>

      <button type="submit" class="btn btn-primary" style="padding: 11px 20px; cursor: pointer;">
        Cari Guru
      </button>

      @if(request()->filled('cari') || (request()->filled('mapel') && request('mapel') !== 'semua'))
        <a href="{{ route('guru.index') }}" class="btn-reset-filter">Reset</a>
      @endif
    </form>

    <!-- INFO HASIL -->
    <div style="margin: 28px 0 20px; font-size: 0.88rem; color: #64748b;">
      Menampilkan <strong>{{ $gurus->count() }}</strong> dari <strong>{{ $gurus->total() }}</strong> tenaga pendidik
      @if(request('cari')) untuk kata kunci "<strong>{{ request('cari') }}</strong>" @endif
      @if(request('mapel') && request('mapel') !== 'semua') pada bidang <strong>{{ request('mapel') }}</strong> @endif
    </div>

    <!-- GRID KARTU GURU -->
    @if($gurus->isNotEmpty())
      <div class="guru-grid">
        @foreach($gurus as $guru)
          <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 20px 16px; text-align: center; box-shadow: 0 4px 16px rgba(0,0,0,0.03);">
            <img
              src="{{ $guru->foto ? asset('storage/' . $guru->foto) : asset('assets/logo.jpg.png') }}"
              alt="{{ $guru->nama }}"
              class="guru-photo">
            <div style="display: inline-block; font-size: 0.72rem; font-weight: 600; color: #1d4ed8; background: #eff6ff; padding: 3px 10px; border-radius: 6px; margin-bottom: 8px;">
              {{ $guru->mapel }}
            </div>
            <h4 style="font-size: 0.98rem; font-weight: 700; color: #18181b; margin-bottom: 4px;">
              {{ $guru->nama }}
            </h4>
            @if($guru->nip)
              <p style="font-size: 0.76rem; color: #64748b; font-family: 'JetBrains Mono', monospace;">
                NIP. {{ $guru->nip }}
              </p>
            @endif
          </div>
        @endforeach
      </div>

      <!-- PAGINATION -->
      @if($gurus->hasPages())
        <div class="pagination-wrap">
          @if($gurus->onFirstPage())
            <span class="page-btn disabled">← Sebelumnya</span>
          @else
            <a href="{{ $gurus->previousPageUrl() }}" class="page-btn">← Sebelumnya</a>
          @endif

          @foreach($gurus->getUrlRange(1, $gurus->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-btn {{ $page == $gurus->currentPage() ? 'active' : '' }}">
              {{ $page }}
            </a>
          @endforeach

          @if($gurus->hasMorePages())
            <a href="{{ $gurus->nextPageUrl() }}" class="page-btn">Selanjutnya →</a>
          @else
            <span class="page-btn disabled">Selanjutnya →</span>
          @endif
        </div>
      @endif
    @else
      <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 48px 24px; text-align: center; color: #64748b;">
        <p style="font-size: 1rem; font-weight: 600; color: #334155; margin-bottom: 6px;">Data guru tidak ditemukan</p>
        <p style="font-size: 0.88rem;">Coba gunakan kata kunci lain atau pilih "Semua Mata Pelajaran".</p>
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