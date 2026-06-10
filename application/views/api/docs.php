<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>API Docs — E-Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background:#f0f2f7; font-family:'Segoe UI',sans-serif; }
  .sidebar { width:240px; min-height:100vh; background:#1a2744; position:fixed; top:0; left:0; padding:24px 16px; }
  .sidebar h5 { color:#fff; font-weight:700; margin-bottom:4px; }
  .sidebar small { color:rgba(255,255,255,.5); }
  .sidebar .nav-link { color:rgba(255,255,255,.7); border-radius:8px; padding:8px 12px; margin:2px 0; font-size:.875rem; }
  .sidebar .nav-link:hover, .sidebar .nav-link.active { background:rgba(74,144,217,.25); color:#7db8ea; }
  .sidebar .back-btn { color:rgba(255,255,255,.6); font-size:.8rem; margin-bottom:20px; text-decoration:none; display:flex; align-items:center; gap:6px; }
  .sidebar .back-btn:hover { color:#fff; }
  .main { margin-left:240px; padding:32px; }
  .badge-get { background:#0d6efd; color:#fff; }
  .badge-post { background:#198754; color:#fff; }
  .endpoint-card { background:#fff; border-radius:12px; padding:24px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
  .endpoint-url { background:#1a2744; color:#7db8ea; padding:10px 16px; border-radius:8px; font-family:monospace; font-size:.9rem; margin:12px 0; }
  .param-table th { background:#f8f9fa; font-size:.8rem; color:#6c757d; text-transform:uppercase; }
  .response-block { background:#1e293b; color:#a5f3fc; border-radius:8px; padding:16px; font-family:monospace; font-size:.82rem; overflow-x:auto; white-space:pre; }
  .section-title { color:#1a2744; font-weight:700; font-size:1.1rem; border-left:4px solid #4a90d9; padding-left:12px; margin:28px 0 16px; }
  .access-badge { font-size:.72rem; padding:3px 8px; border-radius:20px; }
  .access-admin { background:#fff3cd; color:#856404; }
  .access-all { background:#d1e7dd; color:#0a3622; }
  .access-public { background:#e2e3e5; color:#41464b; }
</style>
</head>
<body>

<div class="sidebar">
  <a href="<?= base_url('dashboard') ?>" class="back-btn"><i class="bi bi-arrow-left"></i> Kembali</a>
  <h5><i class="bi bi-book-half me-2"></i>E-Library</h5>
  <small>API Documentation</small>
  <hr style="border-color:rgba(255,255,255,.1); margin:16px 0;">
  <a href="#buku" class="nav-link"><i class="bi bi-braces me-2"></i>GET /api/buku</a>
  <a href="#buku-id" class="nav-link"><i class="bi bi-braces me-2"></i>GET /api/buku/{id}</a>
  <a href="#peminjaman" class="nav-link"><i class="bi bi-braces-asterisk me-2"></i>GET /api/peminjaman</a>
  <a href="#anggota" class="nav-link"><i class="bi bi-braces-asterisk me-2"></i>GET /api/anggota</a>
  <a href="#katalog" class="nav-link"><i class="bi bi-braces me-2"></i>GET /api/katalog</a>
</div>

<div class="main">
  <div class="d-flex align-items-center gap-3 mb-4">
    <div>
      <h3 class="fw-bold mb-0" style="color:#1a2744">API Documentation</h3>
      <p class="text-muted mb-0">E-Library REST API — Base URL: <code><?= base_url('api') ?></code></p>
    </div>
  </div>

  <div class="alert" style="background:#e8f0fe; border-left:4px solid #4a90d9; border-radius:8px;">
    <i class="bi bi-info-circle-fill me-2" style="color:#4a90d9"></i>
    <strong>Autentikasi:</strong> Semua endpoint (kecuali <code>/katalog</code>) memerlukan sesi login aktif.
    Endpoint bertanda <span class="access-badge access-admin">Admin Only</span> hanya bisa diakses oleh akun admin.
  </div>

  <!-- GET /api/buku -->
  <div class="section-title" id="buku">Katalog Buku</div>

  <div class="endpoint-card">
    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge badge-get px-3 py-2">GET</span>
      <strong>/api/buku</strong>
      <span class="access-badge access-all ms-auto">Login Required</span>
    </div>
    <p class="text-muted mb-0">Mengambil daftar buku dengan pagination dan pencarian.</p>
    <div class="endpoint-url"><?= base_url('api/buku') ?>?keyword=&page=1</div>

    <p class="fw-semibold mb-2" style="font-size:.875rem;">Query Parameters</p>
    <table class="table table-sm param-table">
      <thead><tr><th>Parameter</th><th>Tipe</th><th>Wajib</th><th>Keterangan</th></tr></thead>
      <tbody>
        <tr><td><code>keyword</code></td><td>string</td><td>Tidak</td><td>Kata kunci pencarian (judul/pengarang/kategori)</td></tr>
        <tr><td><code>page</code></td><td>integer</td><td>Tidak</td><td>Halaman (default: 1, 10 buku per halaman)</td></tr>
      </tbody>
    </table>

    <p class="fw-semibold mb-2" style="font-size:.875rem;">Contoh Response</p>
    <div class="response-block">{
  "status": "success",
  "message": "OK",
  "data": {
    "total": 10,
    "page": 1,
    "per_page": 10,
    "total_page": 1,
    "buku": [
      {
        "id": 1,
        "judul": "Laskar Pelangi",
        "pengarang": "Andrea Hirata",
        "penerbit": "Bentang Pustaka",
        "tahun_terbit": "2005",
        "isbn": "979-3062-79-7",
        "stok": 5,
        "nama_kategori": "Sastra Indonesia"
      }
    ]
  }
}</div>
    <div class="mt-3">
      <a href="<?= base_url('api/buku') ?>" target="_blank" class="btn btn-sm btn-primary">
        <i class="bi bi-box-arrow-up-right me-1"></i>Coba Endpoint
      </a>
      <a href="<?= base_url('api/buku') ?>?keyword=laskar" target="_blank" class="btn btn-sm btn-outline-secondary ms-2">
        <i class="bi bi-search me-1"></i>Cari "laskar"
      </a>
    </div>
  </div>

  <!-- GET /api/buku/{id} -->
  <div class="endpoint-card" id="buku-id">
    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge badge-get px-3 py-2">GET</span>
      <strong>/api/buku/{id}</strong>
      <span class="access-badge access-all ms-auto">Login Required</span>
    </div>
    <p class="text-muted mb-0">Mengambil detail satu buku berdasarkan ID.</p>
    <div class="endpoint-url"><?= base_url('api/buku') ?>/{id}</div>
    <div class="response-block">{
  "status": "success",
  "message": "OK",
  "data": {
    "id": 1,
    "judul": "Laskar Pelangi",
    "pengarang": "Andrea Hirata",
    "penerbit": "Bentang Pustaka",
    "tahun_terbit": "2005",
    "isbn": "979-3062-79-7",
    "stok": 5,
    "cover": "https://...",
    "sinopsis": "...",
    "nama_kategori": "Sastra Indonesia"
  }
}</div>
    <div class="mt-3">
      <a href="<?= base_url('api/buku/1') ?>" target="_blank" class="btn btn-sm btn-primary">
        <i class="bi bi-box-arrow-up-right me-1"></i>Coba ID = 1
      </a>
    </div>
  </div>

  <!-- GET /api/peminjaman -->
  <div class="section-title" id="peminjaman">Peminjaman</div>
  <div class="endpoint-card">
    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge badge-get px-3 py-2">GET</span>
      <strong>/api/peminjaman</strong>
      <span class="access-badge access-admin ms-auto">Admin Only</span>
    </div>
    <p class="text-muted mb-0">Mengambil data peminjaman. Bisa difilter berdasarkan status.</p>
    <div class="endpoint-url"><?= base_url('api/peminjaman') ?>?status=dipinjam</div>
    <table class="table table-sm param-table">
      <thead><tr><th>Parameter</th><th>Tipe</th><th>Nilai</th></tr></thead>
      <tbody>
        <tr><td><code>status</code></td><td>string</td><td><code>dipinjam</code> / <code>dikembalikan</code> / <code>terlambat</code></td></tr>
      </tbody>
    </table>
    <div class="mt-3">
      <a href="<?= base_url('api/peminjaman') ?>" target="_blank" class="btn btn-sm btn-primary">
        <i class="bi bi-box-arrow-up-right me-1"></i>Coba Endpoint
      </a>
      <a href="<?= base_url('api/peminjaman') ?>?status=dipinjam" target="_blank" class="btn btn-sm btn-outline-secondary ms-2">Filter dipinjam</a>
    </div>
  </div>

  <!-- GET /api/anggota -->
  <div class="section-title" id="anggota">Anggota</div>
  <div class="endpoint-card">
    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge badge-get px-3 py-2">GET</span>
      <strong>/api/anggota</strong>
      <span class="access-badge access-admin ms-auto">Admin Only</span>
    </div>
    <p class="text-muted mb-0">Mengambil seluruh data anggota perpustakaan.</p>
    <div class="endpoint-url"><?= base_url('api/anggota') ?></div>
    <div class="mt-3">
      <a href="<?= base_url('api/anggota') ?>" target="_blank" class="btn btn-sm btn-primary">
        <i class="bi bi-box-arrow-up-right me-1"></i>Coba Endpoint
      </a>
    </div>
  </div>

  <!-- GET /api/katalog -->
  <div class="section-title" id="katalog">Katalog Publik</div>
  <div class="endpoint-card">
    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge badge-get px-3 py-2">GET</span>
      <strong>/api/katalog</strong>
      <span class="access-badge access-public ms-auto">Public</span>
    </div>
    <p class="text-muted mb-0">Katalog buku publik — tidak memerlukan login. Cocok untuk integrasi eksternal.</p>
    <div class="endpoint-url"><?= base_url('api/katalog') ?></div>
    <div class="mt-3">
      <a href="<?= base_url('api/katalog') ?>" target="_blank" class="btn btn-sm btn-primary">
        <i class="bi bi-box-arrow-up-right me-1"></i>Coba Endpoint
      </a>
    </div>
  </div>

</div>

<script>
// Smooth scroll + active nav
document.querySelectorAll('.sidebar .nav-link').forEach(a => {
  a.addEventListener('click', () => {
    document.querySelectorAll('.sidebar .nav-link').forEach(x => x.classList.remove('active'));
    a.classList.add('active');
  });
});
</script>
</body>
</html>
