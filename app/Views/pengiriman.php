<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengiriman - Sistem Manajemen Gudang Percetakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/theme.css'); ?>">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: #f8f9fa;
            padding-bottom: 100px;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .stat-card .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: #7e22ce;
        }
        .stat-card .stat-label {
            color: #666;
            font-size: 0.9rem;
            margin-top: 10px;
        }
        .form-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-section h5 {
            color: #1e3c72;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        .form-label {
            font-weight: 600;
            color: #1e3c72;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px 15px;
            font-size: 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #7e22ce;
            box-shadow: 0 0 0 0.2rem rgba(126, 34, 206, 0.25);
        }
        .btn-custom {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(126, 34, 206, 0.4);
        }
        .table-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .table-data {
            font-size: 0.95rem;
        }
        .table-data thead {
            background: #f8f9fa;
            border-bottom: 2px solid #e0e0e0;
        }
        .table-data th {
            font-weight: 600;
            color: #1e3c72;
            padding: 15px;
        }
        .table-data td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .table-data tbody tr:hover {
            background: #f8f9fa;
        }
        .badge-status {
            font-size: 0.8rem;
            padding: 5px 10px;
            font-weight: 500;
        }
        .badge-menunggu {
            background: #ffc107;
            color: #000;
        }
        .badge-proses {
            background: #0dcaf0;
            color: #000;
        }
        .badge-terima {
            background: #198754;
            color: white;
        }
        .badge-kembali {
            background: #dc3545;
            color: white;
        }
        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
        }
        .footer {
            background: #1e3c72;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            text-align: center;
        }
        .modal-content {
            border: none;
            border-radius: 10px;
        }
        .modal-header {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            color: white;
        }
        .footer-section {
            margin-bottom: 10px;
        }
        .footer-section h5 {
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        .footer-section p {
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-links li {
            margin-bottom: 8px;
            line-height: 1.8;
        }
        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer-links a:hover {
            color: white;
        }
        .social-icons {
            display: flex;
            gap: 15px;
        }
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .social-icons a:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-3px);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
        }
        .footer-bottom p {
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            margin: 0;
        }
        .footer-bottom a {
            color: rgba(255,255,255,0.9);
            transition: color 0.3s ease;
        }
        .footer-bottom a:hover {
            color: white;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div style="background: white; padding: 15px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="bi bi-building" style="font-size: 1.8rem; color: #7e22ce;"></i>
                        <div>
                            <h5 style="margin: 0; color: #1e3c72; font-weight: 700;">Gudang Percetakan</h5>
                            <small style="color: #999;">Sistem Manajemen Terintegrasi</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span style="color: #666; font-size: 0.9rem;">
                        <i class="bi bi-calendar"></i> <?= date('d M Y'); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- NAVBAR -->
    <?= view('components/navbar'); ?>

    <!-- HERO SECTION -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="bi bi-truck"></i> Manajemen Pengiriman</h1>
                    <p style="margin: 0; opacity: 0.9;">Track dan kelola pengiriman hasil cetak Anda</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ALERT -->
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container">
        <!-- STATISTIK -->
        <div class="row mb-4">
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #ffc107;"><?= $pengiriman_menunggu ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-clock-history"></i> Menunggu</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #0dcaf0;"><?= $pengiriman_proses ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-truck"></i> Dalam Pengiriman</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #198754;"><?= $pengiriman_terima ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-check-circle-fill"></i> Terima Penuh</div>
                </div>
            </div>
        </div>

        <!-- FORM BUAT PENGIRIMAN -->
        <div class="form-section">
            <h5><i class="bi bi-plus-circle"></i> Buat Pengiriman Baru</h5>
            <form action="<?= site_url('pengiriman/simpan'); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nomor_pengiriman" class="form-label">Nomor Pengiriman</label>
                        <input type="text" class="form-control" id="nomor_pengiriman" name="nomor_pengiriman" placeholder="Misal: PG-2024-001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="job_order_id" class="form-label">Job Order</label>
                        <select class="form-select" id="job_order_id" name="job_order_id" required>
                            <option value="">-- Pilih Job Order --</option>
                            <?php foreach ($list_joborder as $jo): ?>
                            <option value="<?= $jo['id']; ?>"><?= htmlspecialchars($jo['nomor_jo']); ?> - <?= htmlspecialchars($jo['klien']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_driver" class="form-label">Nama Driver</label>
                        <input type="text" class="form-control" id="nama_driver" name="nama_driver" placeholder="Nama driver pengiriman" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_telp_driver" class="form-label">No. Telepon Driver</label>
                        <input type="tel" class="form-control" id="no_telp_driver" name="no_telp_driver" placeholder="Nomor telepon driver" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_plat_kendaraan" class="form-label">No. Plat Kendaraan</label>
                        <input type="text" class="form-control" id="no_plat_kendaraan" name="no_plat_kendaraan" placeholder="Misal: AB 1234 CD">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="alamat_tujuan" class="form-label">Alamat Tujuan</label>
                        <input type="text" class="form-control" id="alamat_tujuan" name="alamat_tujuan" placeholder="Alamat lengkap tujuan pengiriman" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_penerima" class="form-label">Nama Penerima</label>
                        <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" placeholder="Nama orang yang menerima">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="no_telp_penerima" class="form-label">No. Telepon Penerima</label>
                        <input type="tel" class="form-control" id="no_telp_penerima" name="no_telp_penerima" placeholder="Nomor telepon penerima">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="2" placeholder="Catatan tambahan tentang pengiriman"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-custom"><i class="bi bi-plus-lg"></i> Simpan Pengiriman</button>
                        <button type="reset" class="btn btn-secondary ms-2"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- PENCARIAN & FILTER -->
        <div class="form-section">
            <h5><i class="bi bi-funnel"></i> Pencarian & Filter</h5>
            <form method="GET" action="<?= site_url('pengiriman'); ?>" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Cari No. Pengiriman, driver, atau alamat..." value="<?= $search; ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" <?= $status_filter === 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="Dalam Pengiriman" <?= $status_filter === 'Dalam Pengiriman' ? 'selected' : ''; ?>>Dalam Pengiriman</option>
                        <option value="Terima Penuh" <?= $status_filter === 'Terima Penuh' ? 'selected' : ''; ?>>Terima Penuh</option>
                        <option value="Kembali" <?= $status_filter === 'Kembali' ? 'selected' : ''; ?>>Kembali</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="per_page">
                        <option value="10" <?= $per_page === '10' ? 'selected' : ''; ?>>10 data</option>
                        <option value="25" <?= $per_page === '25' ? 'selected' : ''; ?>>25 data</option>
                        <option value="50" <?= $per_page === '50' ? 'selected' : ''; ?>>50 data</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-custom w-100"><i class="bi bi-search"></i> Cari</button>
                    <a href="<?= site_url('pengiriman'); ?>" class="btn btn-secondary w-100 mt-2"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>

        <!-- TABEL DATA PENGIRIMAN -->
        <div class="table-section">
            <h5><i class="bi bi-table"></i> Daftar Pengiriman</h5>
            <div class="table-responsive">
                <table class="table table-hover table-data">
                    <thead>
                        <tr>
                            <th>No. Pengiriman</th>
                            <th>Driver</th>
                            <th>Tujuan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daftar_pengiriman)): ?>
                        <?php foreach ($daftar_pengiriman as $pg): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($pg['nomor_pengiriman']); ?></strong></td>
                            <td><?= htmlspecialchars($pg['nama_driver'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars(substr($pg['alamat_tujuan'], 0, 30)); ?>...</td>
                            <td><?= date('d M Y', strtotime($pg['tgl_pengiriman'])); ?></td>
                            <td>
                                <?php 
                                $statusClass = match($pg['status']) {
                                    'Menunggu' => 'badge-menunggu',
                                    'Dalam Pengiriman' => 'badge-proses',
                                    'Terima Penuh' => 'badge-terima',
                                    'Kembali' => 'badge-kembali',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge badge-status <?= $statusClass; ?>">
                                    <?= htmlspecialchars($pg['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editPengiriman(<?= $pg['id'] ?>)"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="<?= site_url('pengiriman/delete/' . $pg['id']); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus pengiriman <?= esc($pg['nomor_pengiriman'], 'js') ?>?');">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Belum ada data pengiriman</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            <?php if ($pager): ?>
            <nav aria-label="Page navigation">
                <?= $pager->links() ?>
            </nav>
            <?php endif; ?>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Pengiriman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" action="<?= site_url('pengiriman/update'); ?>" method="POST">
                    <?= csrf_field(); ?>
                    <input type="hidden" id="editId" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNomorPengiriman" class="form-label">Nomor Pengiriman <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNomorPengiriman" name="nomor_pengiriman" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="editStatus" name="status" required>
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Dalam Pengiriman">Dalam Pengiriman</option>
                                    <option value="Terima Penuh">Terima Penuh</option>
                                    <option value="Kembali">Kembali</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNamaDriver" class="form-label">Nama Driver <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNamaDriver" name="nama_driver" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editNoTelpDriver" class="form-label">No. Telp Driver <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNoTelpDriver" name="no_telp_driver" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNoPlatKendaraan" class="form-label">No. Plat Kendaraan</label>
                                <input type="text" class="form-control" id="editNoPlatKendaraan" name="no_plat_kendaraan">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editAlamatTujuan" class="form-label">Alamat Tujuan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editAlamatTujuan" name="alamat_tujuan" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNamaPenerima" class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" id="editNamaPenerima" name="nama_penerima">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editNoTelpPenerima" class="form-label">No. Telp Penerima</label>
                                <input type="text" class="form-control" id="editNoTelpPenerima" name="no_telp_penerima">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editKeterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="editKeterangan" name="keterangan" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-custom">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h5><i class="bi bi-box-seam-fill"></i> Gudang Percetakan</h5>
                        <p class="text-muted">Sistem manajemen gudang percetakan yang modern dan efisien untuk meningkatkan produktivitas perusahaan.</p>
                        <div class="social-icons mt-3">
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-twitter"></i></a>
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h5>Link Penting</h5>
                        <ul class="footer-links">
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Tentang Kami</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Layanan</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Blog</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> Kontak</a></li>
                            <li><a href="#"><i class="bi bi-chevron-right"></i> FAQ</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="footer-section">
                        <h5>Kontak</h5>
                        <ul class="footer-links">
                            <li><i class="bi bi-geo-alt-fill"></i> Jl. Percetakan No. 123, Jakarta</li>
                            <li><i class="bi bi-telephone-fill"></i> (021) 1234-5678</li>
                            <li><i class="bi bi-envelope-fill"></i> info@gudangpercetakan.com</li>
                            <li><i class="bi bi-clock-fill"></i> Senin - Jumat: 08:00 - 17:00</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="mb-0">
                    &copy; 2026 Gudang Percetakan. All rights reserved. | 
                    <a href="#" class="text-decoration-none text-white">Kebijakan Privasi</a> | 
                    <a href="#" class="text-decoration-none text-white">Syarat & Ketentuan</a>
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Initialize theme from localStorage or system preference
        const savedTheme = localStorage.getItem('theme') || (systemPrefersDark ? 'dark' : 'light');
        html.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
        
        // Theme toggle click handler
        themeToggle.addEventListener('click', function(e) {
            e.preventDefault();
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
        
        function updateThemeIcon(theme) {
            const icon = themeToggle.querySelector('i');
            if (theme === 'dark') {
                icon.classList.remove('bi-moon-stars-fill');
                icon.classList.add('bi-sun-fill');
                themeToggle.style.color = '#ffc107';
            } else {
                icon.classList.remove('bi-sun-fill');
                icon.classList.add('bi-moon-stars-fill');
                themeToggle.style.color = 'white';
            }
        }

        function editPengiriman(id) {
            fetch('<?= base_url('pengiriman/edit') ?>/' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editId').value = data.id;
                    document.getElementById('editNomorPengiriman').value = data.nomor_pengiriman;
                    document.getElementById('editNamaDriver').value = data.nama_driver;
                    document.getElementById('editNoTelpDriver').value = data.no_telp_driver || '';
                    document.getElementById('editNoPlatKendaraan').value = data.no_plat_kendaraan || '';
                    document.getElementById('editAlamatTujuan').value = data.alamat_tujuan || '';
                    document.getElementById('editNamaPenerima').value = data.nama_penerima || '';
                    document.getElementById('editNoTelpPenerima').value = data.no_telp_penerima || '';
                    document.getElementById('editStatus').value = data.status;
                    document.getElementById('editKeterangan').value = data.keterangan || '';
                    
                    var modal = new bootstrap.Modal(document.getElementById('modalEdit'));
                    modal.show();
                })
                .catch(error => {
                    alert('Error mengambil data: ' + error);
                    console.error(error);
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>
