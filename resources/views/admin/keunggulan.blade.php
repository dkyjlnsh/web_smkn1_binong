<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Keunggulan Sekolah — Admin SMKN 1 Binong</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.jpg.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
    body { background: #f1f5f9; color: #0f172a; padding: 24px 16px 48px; }
    .container { max-width: 1080px; margin: 0 auto; }

    /* TOPBAR (SAMA DENGAN DASHBOARD) */
    .topbar {
      display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;
      background: #ffffff; padding: 16px 24px; border-radius: 16px;
      border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
      margin-bottom: 24px;
    }
    .brand-admin { display: flex; align-items: center; gap: 12px; }
    .brand-admin img { width: 40px; height: 40px; border-radius: 10px; object-fit: cover; border: 1px solid #e2e8f0; }
    .brand-admin h1 { font-size: 1.05rem; font-weight: 700; color: #0f172a; line-height: 1.2; }
    .brand-admin span { font-size: 0.78rem; color: #64748b; font-weight: 500; }

    .nav-links { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .nav-links a {
      display: inline-flex; align-items: center; gap: 6px;
      text-decoration: none; font-size: 0.86rem; font-weight: 600; color: #475569;
      padding: 8px 14px; border-radius: 10px; transition: all 0.2s ease;
    }
    .nav-links a.active { background: #fef2f2; color: #c8102e; box-shadow: inset 0 0 0 1px #fecaca; }
    .nav-links a:hover:not(.active) { background: #f8fafc; color: #0f172a; }
    .btn-logout {
      background: #0f172a; color: #fff; border: none; padding: 8px 14px;
      border-radius: 10px; cursor: pointer; font-size: 0.85rem; font-weight: 600;
    }

    /* PAGE HEADER & ALERT */
    .page-head {
      display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
      gap: 12px; margin-bottom: 20px;
    }
    .page-head h2 { font-size: 1.35rem; font-weight: 800; color: #0f172a; }
    .page-head p { font-size: 0.88rem; color: #64748b; margin-top: 2px; }
    .btn-back {
      display: inline-flex; align-items: center; gap: 6px;
      background: #ffffff; color: #334155; border: 1px solid #cbd5e1;
      text-decoration: none; padding: 9px 14px; border-radius: 10px;
      font-size: 0.84rem; font-weight: 600;
    }
    .btn-back:hover { background: #f8fafc; }

    .alert-success {
      background: #dcfce7; border: 1px solid #86efac; color: #166534;
      padding: 12px 16px; border-radius: 12px; font-size: 0.88rem; font-weight: 600;
      margin-bottom: 20px;
    }
    .alert-error {
      background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b;
      padding: 12px 16px; border-radius: 12px; font-size: 0.86rem; margin-bottom: 20px;
    }

    /* CARD & FORM */
    .card {
      background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px;
      padding: 24px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
      margin-bottom: 24px;
    }
    .card-title {
      display: flex; align-items: center; gap: 8px;
      font-size: 1.02rem; font-weight: 700; color: #0f172a; margin-bottom: 16px;
    }
    .form-row { display: grid; grid-template-columns: 1fr 130px; gap: 14px; margin-bottom: 14px; }
    @media (max-width: 640px) { .form-row { grid-template-columns: 1fr; } }

    label { display: block; font-size: 0.82rem; font-weight: 600; color: #334155; margin-bottom: 6px; }
    input[type="text"], input[type="number"], textarea {
      width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px;
      font-size: 0.9rem; color: #0f172a; background: #fff; transition: border-color 0.2s;
    }
    input:focus, textarea:focus { outline: none; border-color: #c8102e; }

    .btn-primary {
      display: inline-flex; align-items: center; gap: 6px;
      background: #c8102e; color: #fff; border: none; padding: 10px 18px;
      border-radius: 10px; font-size: 0.88rem; font-weight: 600; cursor: pointer;
    }
    .btn-primary:hover { background: #a50d26; }

    .btn-save {
      display: inline-flex; align-items: center; gap: 6px;
      background: #0f172a; color: #fff; border: none; padding: 8px 14px;
      border-radius: 9px; font-size: 0.82rem; font-weight: 600; cursor: pointer;
    }
    .btn-save:hover { background: #334155; }

    .btn-delete {
      display: inline-flex; align-items: center; gap: 6px;
      background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca;
      padding: 8px 14px; border-radius: 9px; font-size: 0.82rem; font-weight: 600; cursor: pointer;
    }
    .btn-delete:hover { background: #fecaca; }

    /* ITEM LIST */
    .item-card {
      background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px;
      padding: 20px; margin-bottom: 16px;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
    }
    .item-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9;
    }
    .badge-num {
      background: #fee2e2; color: #c8102e; font-size: 0.78rem; font-weight: 700;
      padding: 4px 10px; border-radius: 8px;
    }
    .item-actions {
      display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;
      gap: 10px; margin-top: 14px;
    }
  </style>
</head>
<body>
  <div class="container">
    @include('admin.partials.navbar')

    <div class="page-head">
      <div>
        <h2>Kelola Keunggulan Sekolah</h2>
        <p>Atur poin keunggulan utama ("Mengapa Starbin") yang tampil di halaman beranda.</p>
      </div>
      <a href="{{ route('admin.dashboard') }}" class="btn-back">
        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Kembali ke Dashboard
      </a>
    </div>

    @if(session('sukses'))
      <div class="alert-success">✓ {{ session('sukses') }}</div>
    @endif

    @if($errors->any())
      <div class="alert-error">
        @foreach($errors->all() as $err)
          <div>• {{ $err }}</div>
        @endforeach
      </div>
    @endif

    <!-- FORM TAMBAH KEUNGGULAN -->
    <div class="card">
      <div class="card-title">
        <i data-lucide="plus-circle" style="width:18px;height:18px;color:#c8102e;"></i>
        Tambah Poin Keunggulan Baru
      </div>

      <form action="{{ route('admin.keunggulan.store') }}" method="POST">
        @csrf
        <div class="form-row">
          <div>
            <label for="judul">Judul Keunggulan</label>
            <input type="text" id="judul" name="judul" placeholder="Contoh: Pendidikan Ketarunaan" required>
          </div>
          <div>
            <label for="urutan">Urutan Tampil</label>
            <input type="number" id="urutan" name="urutan" value="{{ $keunggulans->count() + 1 }}" min="1" required>
          </div>
        </div>

        <div style="margin-bottom: 16px;">
          <label for="deskripsi">Deskripsi Singkat</label>
          <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan poin keunggulan sekolah secara singkat dan jelas..." required></textarea>
        </div>

        <button type="submit" class="btn-primary">
          <i data-lucide="save" style="width:16px;height:16px;"></i> Simpan Keunggulan
        </button>
      </form>
    </div>

    <!-- DAFTAR KEUNGGULAN (EDIT & HAPUS) -->
    <div class="card-title" style="margin-bottom: 12px;">
      <i data-lucide="sparkles" style="width:18px;height:18px;color:#b45309;"></i>
      Daftar Keunggulan Terpasang ({{ $keunggulans->count() }})
    </div>

    @forelse($keunggulans as $index => $item)
      <div class="item-card">
        <div class="item-header">
          <span class="badge-num">POIN {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
          <span style="font-size: 0.78rem; color: #64748b;">Urutan: #{{ $item->urutan }}</span>
        </div>

        <form id="update-keunggulan-{{ $item->id }}" action="{{ route('admin.keunggulan.update', $item->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="form-row">
            <div>
              <label>Judul Keunggulan</label>
              <input type="text" name="judul" value="{{ $item->judul }}" required>
            </div>
            <div>
              <label>Urutan</label>
              <input type="number" name="urutan" value="{{ $item->urutan }}" min="1" required>
            </div>
          </div>

          <div>
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="2" required>{{ $item->deskripsi }}</textarea>
          </div>
        </form>

        <div class="item-actions">
          <form action="{{ route('admin.keunggulan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus poin keunggulan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete">
              <i data-lucide="trash-2" style="width:14px;height:14px;"></i> Hapus
            </button>
          </form>

          <button type="submit" form="update-keunggulan-{{ $item->id }}" class="btn-save">
            <i data-lucide="check" style="width:14px;height:14px;"></i> Simpan Perubahan
          </button>
        </div>
      </div>
    @empty
      <div class="card" style="text-align: center; color: #64748b; font-size: 0.9rem;">
        Belum ada data keunggulan di database. Saat ini halaman beranda masih menampilkan 3 poin keunggulan bawaan. Tambahkan poin pertama di formulir atas untuk menggantinya!
      </div>
    @endforelse
  </div>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>