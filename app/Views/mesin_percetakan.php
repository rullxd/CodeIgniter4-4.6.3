<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesin Percetakan - Sistem Manajemen Gudang Percetakan</title>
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
        .navbar-custom {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-custom .nav-link {
            color: rgba(255,255,255,0.8) !important;
            transition: all 0.3s ease;
        }
        .navbar-custom .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        .navbar-custom .nav-link.active {
            color: #00d4ff !important;
            font-weight: 600;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .hero-section h1 {
            font-weight: 700;
            margin-bottom: 10px;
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
        .table-section h5 {
            color: #1e3c72;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .table-data {
            font-size: 0.95rem;
        }
        .table-data thead {
            background: #f8f9fa;
            border-top: 1px solid #e0e0e0;
            border-bottom: 2px solid #e0e0e0;
        }
        .table-data th {
            font-weight: 600;
            color: #1e3c72;
            padding: 15px;
            text-align: left;
        }
        .table-data td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .table-data tbody tr:hover {
            background: #f8f9fa;
        }
        .badge-kondisi {
            font-size: 0.85rem;
            padding: 5px 12px;
            font-weight: 500;
        }
        .badge-baik {
            background: #198754;
            color: white;
        }
        .badge-cukup {
            background: #ffc107;
            color: #000;
        }
        .badge-rusak {
            background: #dc3545;
            color: white;
        }
        .badge-nonaktif {
            background: #6c757d;
            color: white;
        }
        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
        }
        .pagination {
            justify-content: center;
            margin-top: 25px;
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
            box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        }
        .modal-header {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            color: white;
            border: none;
        }
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        .theme-toggle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(20deg);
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
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= site_url('dashboard'); ?>" style="color: white; font-size: 1.3rem;">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('dashboard'); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('staff'); ?>"><i class="bi bi-people"></i> Data Staf</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= site_url('mesin'); ?>"><i class="bi bi-printer"></i> Mesin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('inventori'); ?>"><i class="bi bi-box"></i> Inventori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('job-order'); ?>"><i class="bi bi-briefcase"></i> Job Order</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('pengiriman'); ?>"><i class="bi bi-truck"></i> Pengiriman</a>
                    </li>
                    <li class="nav-item ms-3">
                        <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="bi bi-printer-fill"></i> Manajemen Mesin Percetakan</h1>
                    <p style="margin: 0; opacity: 0.9;">Kelola dan monitor semua mesin percetakan Anda</p>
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
        <!-- STATISTIK MESIN -->
        <div class="row mb-4">
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value"><?= $total_mesin ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-printer-fill"></i> Total Mesin</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #198754;"><?= $mesin_baik ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-check-circle-fill"></i> Kondisi Baik</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #dc3545;"><?= ($total_mesin ?? 0) - ($mesin_baik ?? 0); ?></div>
                    <div class="stat-label"><i class="bi bi-exclamation-triangle-fill"></i> Perlu Perbaikan</div>
                </div>
            </div>
        </div>

        <!-- FORM TAMBAH MESIN -->
        <div class="form-section">
            <h5><i class="bi bi-plus-circle"></i> Tambah Mesin Percetakan Baru</h5>
            <form action="<?= site_url('mesin/simpan'); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kode_mesin" class="form-label">Kode Mesin</label>
                        <input type="text" class="form-control" id="kode_mesin" name="kode_mesin" placeholder="Misal: MES001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama_mesin" class="form-label">Nama Mesin</label>
                        <input type="text" class="form-control" id="nama_mesin" name="nama_mesin" placeholder="Misal: Mesin Offset HD2000" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tipe" class="form-label">Tipe Mesin</label>
                        <input type="text" class="form-control" id="tipe" name="tipe" placeholder="Misal: Offset, Digital" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tahun_pembelian" class="form-label">Tahun Pembelian</label>
                        <input type="number" class="form-control" id="tahun_pembelian" name="tahun_pembelian" placeholder="2024" min="2000" max="2099" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kapasitas" class="form-label">Kapasitas (lembar/jam)</label>
                        <input type="number" class="form-control" id="kapasitas" name="kapasitas" placeholder="Misal: 10000" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="kondisi" class="form-label">Kondisi</label>
                        <select class="form-select" id="kondisi" name="kondisi" required>
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baik">Baik</option>
                            <option value="Cukup">Cukup</option>
                            <option value="Rusak">Rusak</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="lokasi" class="form-label">Lokasi (Ruangan)</label>
                        <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Misal: Ruang Cetak 1" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Informasi tambahan">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-custom"><i class="bi bi-plus-lg"></i> Simpan Mesin</button>
                        <button type="reset" class="btn btn-secondary ms-2"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- PENCARIAN & FILTER -->
        <div class="form-section">
            <h5><i class="bi bi-funnel"></i> Pencarian & Filter</h5>
            <form method="GET" action="<?= site_url('mesin'); ?>" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Cari kode, nama, atau tipe mesin..." value="<?= $search ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="kondisi">
                        <option value="">-- Semua Kondisi --</option>
                        <option value="Baik" <?= ($kondisi_filter ?? '') === 'Baik' ? 'selected' : ''; ?>>Baik</option>
                        <option value="Cukup" <?= ($kondisi_filter ?? '') === 'Cukup' ? 'selected' : ''; ?>>Cukup</option>
                        <option value="Rusak" <?= ($kondisi_filter ?? '') === 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                        <option value="Non-Aktif" <?= ($kondisi_filter ?? '') === 'Non-Aktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="per_page">
                        <option value="10" <?= ($per_page ?? 10) == 10 ? 'selected' : ''; ?>>10 data</option>
                        <option value="25" <?= ($per_page ?? 10) == 25 ? 'selected' : ''; ?>>25 data</option>
                        <option value="50" <?= ($per_page ?? 10) == 50 ? 'selected' : ''; ?>>50 data</option>
                        <option value="100" <?= ($per_page ?? 10) == 100 ? 'selected' : ''; ?>>100 data</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-custom w-100"><i class="bi bi-search"></i> Cari</button>
                    <a href="<?= site_url('mesin'); ?>" class="btn btn-secondary w-100 mt-2"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>

        <!-- TABEL DATA MESIN -->
        <div class="table-section">
            <h5><i class="bi bi-table"></i> Daftar Mesin Percetakan</h5>
            <p style="color: #666; font-size: 0.9rem;">
                <strong>Total:</strong> <?= $total_mesin; ?> mesin 
                <?php if ($search || ($kondisi_filter ?? '')): ?>
                    | <strong>Hasil pencarian:</strong> <?= count($daftar_mesin ?? []); ?> data
                <?php endif; ?>
            </p>
            <div class="table-responsive">
                <table class="table table-hover table-data">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Mesin</th>
                            <th>Tipe</th>
                            <th>Kapasitas</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daftar_mesin)): ?>
                        <?php foreach ($daftar_mesin as $mesin): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($mesin['kode_mesin']); ?></strong></td>
                            <td><?= htmlspecialchars($mesin['nama_mesin']); ?></td>
                            <td><?= htmlspecialchars($mesin['tipe']); ?></td>
                            <td><?= $mesin['kapasitas'] ? number_format((float)$mesin['kapasitas'], 0, ',', '.') . ' lembar/jam' : '-'; ?></td>
                            <td>
                                <?php 
                                $kondisiClass = match($mesin['kondisi']) {
                                    'Baik' => 'badge-baik',
                                    'Cukup' => 'badge-cukup',
                                    'Rusak' => 'badge-rusak',
                                    'Non-Aktif' => 'badge-nonaktif',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge badge-kondisi <?= $kondisiClass; ?>">
                                    <?= htmlspecialchars($mesin['kondisi']); ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($mesin['lokasi']); ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editMesin(<?= $mesin['id']; ?>)" data-bs-toggle="modal" data-bs-target="#modalEdit">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <form action="<?= site_url('mesin/delete/' . $mesin['id']); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus?');">
                                    <?= csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Belum ada data mesin</p>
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
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Mesin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" action="<?= site_url('mesin/update'); ?>" method="POST">
                    <?= csrf_field(); ?>
                    <input type="hidden" id="editId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editKodeMesin" class="form-label">Kode Mesin</label>
                            <input type="text" class="form-control" id="editKodeMesin" name="kode_mesin" required>
                        </div>
                        <div class="mb-3">
                            <label for="editNamaMesin" class="form-label">Nama Mesin</label>
                            <input type="text" class="form-control" id="editNamaMesin" name="nama_mesin" required>
                        </div>
                        <div class="mb-3">
                            <label for="editTipe" class="form-label">Tipe</label>
                            <input type="text" class="form-control" id="editTipe" name="tipe" required>
                        </div>
                        <div class="mb-3">
                            <label for="editKapasitas" class="form-label">Kapasitas</label>
                            <input type="number" class="form-control" id="editKapasitas" name="kapasitas" required>
                        </div>
                        <div class="mb-3">
                            <label for="editKondisi" class="form-label">Kondisi</label>
                            <select class="form-select" id="editKondisi" name="kondisi" required>
                                <option value="Baik">Baik</option>
                                <option value="Cukup">Cukup</option>
                                <option value="Rusak">Rusak</option>
                                <option value="Non-Aktif">Non-Aktif</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editLokasi" class="form-label">Lokasi</label>
                            <input type="text" class="form-control" id="editLokasi" name="lokasi" required>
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
    <div class="footer">
        <div class="container">
            <p style="margin: 0; font-size: 0.9rem;">
                &copy; 2024 Sistem Manajemen Gudang Percetakan | Dibuat dengan <i class="bi bi-heart-fill" style="color: #ff69b4;"></i>
            </p>
        </div>
    </div>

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

        const BASE_URL = "<?= site_url(); ?>";
        // Edit mesin function
        async function editMesin(id) {
            try {
                const response = await fetch(`${BASE_URL}mesin/edit/${id}`);
                const data = await response.json();
                
                document.getElementById('editId').value = data.id;
                document.getElementById('editKodeMesin').value = data.kode_mesin;
                document.getElementById('editNamaMesin').value = data.nama_mesin;
                document.getElementById('editTipe').value = data.tipe;
                document.getElementById('editKapasitas').value = data.kapasitas;
                document.getElementById('editKondisi').value = data.kondisi;
                document.getElementById('editLokasi').value = data.lokasi;
            } catch (error) {
                alert('Gagal mengambil data mesin');
            }
        }

        // Auto-dismiss alerts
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
