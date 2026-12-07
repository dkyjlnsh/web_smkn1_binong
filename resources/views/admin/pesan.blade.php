<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Masuk — Admin SMKN 1 Binong</title>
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

    /* CARDS */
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

    /* BUTTONS & ALERTS */
    .btn-view {
      background: #0284c7; color: #fff; border: none; padding: 6px 12px;
      border-radius: 8px; font-size: 0.82rem; cursor: pointer; font-weight: 600;
      transition: background 0.2s;
    }
    .btn-view:hover { background: #0369a1; }
    .btn-danger {
      background: #ef4444; color: #fff; border: none; padding: 6px 12px;
      border-radius: 8px; font-size: 0.82rem; cursor: pointer; font-weight: 600;
      transition: background 0.2s;
    }
    .btn-danger:hover { background: #dc2626; }
    .aksi-group { display: flex; align-items: center; gap: 6px; white-space: nowrap; }
    .alert {
      background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;
      padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; font-size: 0.9rem; font-weight: 500;
    }

    /* TABLE */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 14px 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: middle; }
    th { background: #f8fafc; font-weight: 600; color: #475569; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.03em; }
    tr:hover td { background: #f8fafc; }
    .email-link { color: #1d4ed8; text-decoration: none; font-weight: 500; }
    .email-link:hover { text-decoration: underline; }
    .pesan-preview { max-width: 280px; color: #334155; }

    /* MODAL */
    .modal-bg {
      display: none; position: fixed; inset: 0;
      background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px);
      align-items: center; justify-content: center; padding: 20px; z-index: 99;
    }
    .modal-bg.show { display: flex; }
    .modal-box {
      background: #fff; width: 100%; max-width: 560px; padding: 28px;
      border-radius: 16px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
    }
    .modal-header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;
    }
    .modal-header h2 { font-size: 1.15rem; font-weight: 700; color: #0f172a; }
    .detail-meta {
      background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;
      padding: 14px 16px; margin-bottom: 16px; font-size: 0.88rem;
      display: grid; gap: 6px;
    }
    .detail-meta span { color: #64748b; font-weight: 500; }
    .detail-isi {
      background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
      padding: 16px; font-size: 0.94rem; line-height: 1.65; color: #1e293b;
      max-height: 300px; overflow-y: auto; white-space: pre-wrap; word-break: break-word;
    }
  </style>
</head>
<body>
  <div class="container">
    @include('admin.partials.navbar')

    @if(session('sukses'))
      <div class="alert">✓ {{ session('sukses') }}</div>
    @endif

    <div class="card">
      <div class="card-header">
        <h2>Daftar Pesan &amp; Pertanyaan Pengunjung ({{ $pesans->count() }})</h2>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Nama Pengirim</th>
              <th>Email</th>
              <th>Isi Pesan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($pesans as $pesan)
              <tr>
                <td style="white-space: nowrap;">{{ $pesan->created_at->format('d M Y, H:i') }}</td>
                <td><strong>{{ $pesan->nama }}</strong></td>
                <td><a href="mailto:{{ $pesan->email }}" class="email-link">{{ $pesan->email }}</a></td>
                <td class="pesan-preview">{{ \Illuminate\Support\Str::limit($pesan->pesan, 60) }}</td>
                <td>
                  <div class="aksi-group">
                    <button
                      type="button"
                      class="btn-view"
                      onclick="bukaDetailPesan(
                        {{ json_encode($pesan->created_at->format('d M Y, H:i')) }},
                        {{ json_encode($pesan->nama) }},
                        {{ json_encode($pesan->email) }},
                        {{ json_encode($pesan->pesan) }}
                      )"
                    >Lihat</button>
                    <form action="{{ route('admin.pesan.destroy', $pesan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">Belum ada pesan masuk.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- MODAL DETAIL PESAN -->
  <div class="modal-bg" id="modalDetailPesan" onclick="if(event.target === this) tutupDetailPesan()">
    <div class="modal-box">
      <div class="modal-header">
        <h2>Detail Pesan Masuk</h2>
        <button type="button" onclick="tutupDetailPesan()" style="background: none; border: none; font-size: 1.3rem; color: #64748b; cursor: pointer;">&times;</button>
      </div>

      <div class="detail-meta">
        <div><span>Tanggal Kirim:</span> <strong id="detailTanggal"></strong></div>
        <div><span>Nama Pengirim:</span> <strong id="detailNama"></strong></div>
        <div><span>Email:</span> <a id="detailEmail" href="#" class="email-link"></a></div>
      </div>

      <div style="font-size: 0.84rem; font-weight: 600; color: #475569; margin-bottom: 6px;">Isi Pesan Lengkap:</div>
      <div class="detail-isi" id="detailIsi"></div>

      <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
        <a id="btnBalasEmail" href="#" style="text-decoration: none; background: #0f172a; color: #fff; padding: 10px 16px; border-radius: 10px; font-size: 0.88rem; font-weight: 600;">Balas via Email</a>
        <button type="button" onclick="tutupDetailPesan()" style="padding: 10px 16px; border: 1px solid #cbd5e1; background: #fff; border-radius: 10px; cursor: pointer; font-weight: 600;">Tutup</button>
      </div>
    </div>
  </div>

  <script>
    lucide.createIcons();

    function bukaDetailPesan(tanggal, nama, email, isi) {
      document.getElementById('detailTanggal').textContent = tanggal;
      document.getElementById('detailNama').textContent = nama;

      const emailLink = document.getElementById('detailEmail');
      emailLink.textContent = email;
      emailLink.href = 'mailto:' + email;

      document.getElementById('btnBalasEmail').href = 'mailto:' + email + '?subject=Balasan%20Pesan%20-%20SMKN%201%20Binong';
      document.getElementById('detailIsi').textContent = isi;

      document.getElementById('modalDetailPesan').classList.add('show');
    }

    function tutupDetailPesan() {
      document.getElementById('modalDetailPesan').classList.remove('show');
    }
  </script>
</body>
</html>