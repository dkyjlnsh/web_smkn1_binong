<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Banner Sekolah — Admin SMKN 1 Binong</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/logo.jpg.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
    body { background: #f1f5f9; color: #0f172a; padding: 24px 16px 48px; }
    .container { max-width: 1080px; margin: 0 auto; }

    /* TOPBAR */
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
      transition: background 0.2s;
    }
    .btn-logout:hover { background: #334155; }

    /* CARDS & FORMS */
    .card {
      background: #ffffff; padding: 28px; border-radius: 16px;
      border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
      margin-bottom: 24px;
    }
    .card-header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #f1f5f9;
    }
    .card-header h2 { font-size: 1.15rem; font-weight: 700; color: #0f172a; }
    .form-group { margin-bottom: 16px; }
    label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 6px; color: #334155; }
    input[type="text"], input[type="file"] {
      width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 10px;
      font-size: 0.92rem; color: #0f172a; background: #f8fafc; transition: all 0.2s;
    }
    input:focus {
      outline: none; background: #ffffff; border-color: #c8102e;
      box-shadow: 0 0 0 3px rgba(200, 16, 46, 0.12);
    }
    .checkbox-row { display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 600; color: #334155; margin-bottom: 18px; }
    .checkbox-row input { width: 17px; height: 17px; accent-color: #c8102e; }

    /* BUTTONS & ALERTS */
    .btn-primary {
      display: inline-flex; align-items: center; gap: 8px;
      background: #c8102e; color: #fff; border: none; padding: 11px 20px;
      border-radius: 10px; font-weight: 600; font-size: 0.9rem; cursor: pointer;
      box-shadow: 0 4px 12px rgba(200, 16, 46, 0.22); transition: all 0.2s;
    }
    .btn-primary:hover { background: #a50d26; transform: translateY(-1px); }
    .btn-edit { background: #f59e0b; color: #fff; border: none; padding: 7px 13px; border-radius: 8px; font-size: 0.82rem; cursor: pointer; font-weight: 600; }
    .btn-edit:hover { background: #d97706; }
    .btn-danger { background: #ef4444; color: #fff; border: none; padding: 7px 13px; border-radius: 8px; font-size: 0.82rem; cursor: pointer; font-weight: 600; }
    .btn-danger:hover { background: #dc2626; }
    .alert {
      background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;
      padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500;
    }
    .alert-error {
      background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;
      padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem;
    }

    /* BANNER GRID */
    .banner-grid {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }
    .banner-item {
      border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden;
      background: #f8fafc; display: flex; flex-direction: column;
    }
    .banner-item img {
      width: 100%; height: 175px; object-fit: cover; background: #1e293b;
      border-bottom: 1px solid #e2e8f0;
    }
    .banner-body { padding: 16px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; }
    .badge-aktif { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 700; background: #dcfce7; color: #166534; }
    .badge-nonaktif { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 0.75rem; font-weight: 600; background: #e2e8f0; color: #475569; }
    .aksi-wrap { display: flex; gap: 8px; }

    /* MODAL */
    .modal-bg { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 20px; z-index: 99; }
    .modal-bg.show { display: flex; }
    .modal-box { background: #fff; width: 100%; max-width: 520px; padding: 28px; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.18); }
    .modal-box h2 { font-size: 1.2rem; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
  </style>
</head>
<body>
  <div class="container">
    @include('admin.partials.navbar')

    @if(session('sukses'))
      <div class="alert">✓ {{ session('sukses') }}</div>
    @endif

    @if($errors->any())
      <div class="alert-error">
        <strong>Periksa kembali inputan kamu:</strong>
        <ul style="margin-top: 6px; padding-left: 18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- FORM UPLOAD BANNER -->
    <div class="card">
      <div class="card-header">
        <h2>Upload Banner Sekolah (Hero Beranda)</h2>
      </div>
      <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label for="judul">Keterangan / Nama Banner (Opsional)</label>
          <input type="text" id="judul" name="judul" placeholder="Contoh: Gedung Utama SMKN 1 Binong">
        </div>
        <div class="form-group">
          <label for="gambar">Foto Banner (Disarankan lanskap 1920x1080px, maks. 20MB)</label>
          <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp" required>
        </div>
        <label class="checkbox-row">
          <input type="checkbox" name="aktif" value="1" checked>
          Jadikan banner utama yang tampil sekarang di halaman depan
        </label>
        <button type="submit" class="btn-primary">
          <i data-lucide="image-plus" style="width:16px;height:16px;"></i> Simpan Banner
        </button>
      </form>
    </div>

    <!-- DAFTAR BANNER -->
    <div class="card">
      <div class="card-header">
        <h2>Daftar Banner Tersimpan ({{ $banners->count() }})</h2>
      </div>

      @if($banners->isNotEmpty())
        <div class="banner-grid">
          @foreach($banners as $item)
            <div class="banner-item">
              <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
              <div class="banner-body">
                <div>
                  <div style="margin-bottom: 8px;">
                    @if($item->aktif)
                      <span class="badge-aktif">● Aktif di Beranda</span>
                    @else
                      <span class="badge-nonaktif">Cadangan</span>
                    @endif
                  </div>
                  <h3 style="font-size: 0.98rem; font-weight: 700; color: #0f172a;">
                    {{ $item->judul ?: 'Banner Sekolah' }}
                  </h3>
                </div>
                <div class="aksi-wrap">
                  <button
                    type="button"
                    class="btn-edit"
                    onclick="bukaEditBanner({{ $item->id }}, {{ json_encode($item->judul ?? '') }}, {{ $item->aktif ? 'true' : 'false' }})"
                  >Edit</button>
                  <form action="{{ route('admin.banner.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus banner ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Hapus</button>
                  </form>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <p style="text-align: center; color: #64748b; padding: 20px;">
          Belum ada banner yang diunggah (halaman depan menggunakan latar gelap bawaan).
        </p>
      @endif
    </div>
  </div>

  <!-- MODAL EDIT BANNER -->
  <div class="modal-bg" id="modalEditBanner">
    <div class="modal-box">
      <h2>Edit Banner Sekolah</h2>
      <form id="formEditBanner" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label>Keterangan / Nama Banner</label>
          <input type="text" id="editJudulBanner" name="judul">
        </div>
        <div class="form-group">
          <label>Ganti Foto Banner (Kosongkan jika tidak ingin mengganti gambar)</label>
          <input type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
        </div>
        <label class="checkbox-row">
          <input type="checkbox" id="editAktifBanner" name="aktif" value="1">
          Tampilkan sebagai banner utama di halaman depan
        </label>
        <div style="display: flex; gap: 10px; justify-content: flex-end;">
          <button type="button" onclick="tutupEditBanner()" style="padding: 10px 16px; border: 1px solid #cbd5e1; background: #fff; border-radius: 10px; cursor: pointer; font-weight: 600;">Batal</button>
          <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    lucide.createIcons();

    function bukaEditBanner(id, judul, aktif) {
      document.getElementById('formEditBanner').action = '/admin/banner/' + id;
      document.getElementById('editJudulBanner').value = judul;
      document.getElementById('editAktifBanner').checked = aktif;
      document.getElementById('modalEditBanner').classList.add('show');
    }

    function tutupEditBanner() {
      document.getElementById('modalEditBanner').classList.remove('show');
    }
  </script>
</body>
</html>