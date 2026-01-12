<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?= base_url('css/theme.css'); ?>">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            min-height: 100vh;
            padding-bottom: 60px;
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
        .badge-status {
            font-size: 0.85rem;
            padding: 5px 12px;
            font-weight: 500;
        }
        .badge-aktif {
            background: #198754;
            color: white;
        }
        .badge-cuti {
            background: #ffc107;
            color: #000;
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
                        <a class="nav-link active" href="<?= site_url('staff'); ?>"><i class="bi bi-people"></i> Data Staf</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('mesin'); ?>"><i class="bi bi-printer"></i> Mesin</a>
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
                    <h1><i class="bi bi-people-fill"></i> Manajemen Staf Gudang</h1>
                    <p style="margin: 0; opacity: 0.9;">Kelola data karyawan gudang dengan mudah dan efisien</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ALERT -->
    <div class="container"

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
        <!-- STATISTIK STAFF -->
        <div class="row mb-4">
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value"><?= $total_staff ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-people-fill"></i> Total Staf</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #198754;"><?= $staff_aktif ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-check-circle-fill"></i> Staf Aktif</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #ffc107;"><?= $staff_cuti ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-calendar-x-fill"></i> Staf Cuti</div>
                </div>
            </div>
        </div>

        <!-- FORM TAMBAH STAF -->
        <div class="form-section">
            <h5><i class="bi bi-person-plus-fill"></i> Tambah Data Staf Baru</h5>
            <form action="<?= base_url('staff/simpan') ?>" method="post" id="staffForm">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" class="form-control" id="nip" name="nip" placeholder="STF001" required>
                        </div>
                    </div>
                    
                    <div class="col-md-8 mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jabatan" class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                            <select class="form-select" id="jabatan" name="jabatan" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <option value="Supervisor Gudang">Supervisor Gudang</option>
                                <option value="Admin Gudang">Admin Gudang</option>
                                <option value="Operator Mesin Cetak">Operator Mesin Cetak</option>
                                <option value="Quality Control">Quality Control</option>
                                <option value="Staff Packing">Staff Packing</option>
                                <option value="Staff Finishing">Staff Finishing</option>
                                <option value="Staff Inventory">Staff Inventory</option>
                                <option value="Operator Mesin Potong">Operator Mesin Potong</option>
                                <option value="Kasir">Kasir</option>
                                <option value="Driver">Driver</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="no_telepon" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                            <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="081234567890" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-house-fill"></i></span>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="shift" class="form-label">Shift Kerja <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock-fill"></i></span>
                            <select class="form-select" id="shift" name="shift" required>
                                <option value="">-- Pilih Shift --</option>
                                <option value="Pagi">Pagi (07:00 - 15:00)</option>
                                <option value="Siang">Siang (15:00 - 23:00)</option>
                                <option value="Malam">Malam (23:00 - 07:00)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on"></i></span>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Non-Aktif">Non-Aktif</option>
                                <option value="Cuti">Cuti</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="card animate-fade-in">
        <div class="card-body">
            <form action="<?= base_url('staff') ?>" method="get" class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label"><i class="bi bi-search"></i> Pencarian</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="NIP, nama, jabatan..." 
                           value="<?= esc($search ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label for="jabatan" class="form-label"><i class="bi bi-briefcase"></i> Jabatan</label>
                    <select class="form-select" id="jabatan" name="jabatan">
                        <option value="">Semua</option>
                        <?php foreach ($list_jabatan as $j): ?>
                        <option value="<?= esc($j['jabatan']) ?>" <?= ($jabatan_filter == $j['jabatan']) ? 'selected' : '' ?>>
                            <?= esc($j['jabatan']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="shift" class="form-label"><i class="bi bi-clock"></i> Shift</label>
                    <select class="form-select" id="shift" name="shift">
                        <option value="">Semua</option>
                        <option value="Pagi" <?= ($shift_filter == 'Pagi') ? 'selected' : '' ?>>Pagi</option>
                        <option value="Siang" <?= ($shift_filter == 'Siang') ? 'selected' : '' ?>>Siang</option>
                        <option value="Malam" <?= ($shift_filter == 'Malam') ? 'selected' : '' ?>>Malam</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="status" class="form-label"><i class="bi bi-toggle-on"></i> Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">Semua</option>
                        <option value="Aktif" <?= ($status_filter == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                        <option value="Non-Aktif" <?= ($status_filter == 'Non-Aktif') ? 'selected' : '' ?>>Non-Aktif</option>
                        <option value="Cuti" <?= ($status_filter == 'Cuti') ? 'selected' : '' ?>>Cuti</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <label for="per_page" class="form-label">Per Hal</label>
                    <select class="form-select" id="per_page" name="per_page">
                        <option value="10" <?= $per_page == 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $per_page == 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $per_page == 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="<?= base_url('staff') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

        <!-- TABEL DATA STAFF -->
        <div class="table-section">
            <h5><i class="bi bi-table"></i> Daftar Staf Gudang Percetakan</h5>
            <div class="table-responsive">
                <table class="table table-data">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%">NIP</th>
                            <th width="18%">Nama Lengkap</th>
                            <th width="15%">Jabatan</th>
                            <th width="12%">No. Telepon</th>
                            <th width="20%">Alamat</th>
                            <th width="8%">Shift</th>
                            <th width="8%">Status</th>
                            <th width="12%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($daftar_staff)): ?>
                        <?php $no = 1 + (($pager->getCurrentPage() - 1) * $per_page); 
                        foreach ($daftar_staff as $staff): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= esc($staff['nip']) ?></strong></td>
                            <td><?= esc($staff['nama_lengkap']) ?></td>
                            <td><?= esc($staff['jabatan']) ?></td>
                            <td><?= esc($staff['no_telepon']) ?></td>
                            <td><?= esc($staff['alamat']) ?></td>
                            <td>
                                <span class="badge <?= $staff['shift'] == 'Pagi' ? 'bg-warning' : ($staff['shift'] == 'Siang' ? 'bg-info' : 'bg-dark') ?>">
                                    <?= esc($staff['shift']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-status <?= $staff['status'] == 'Aktif' ? 'badge-aktif' : ($staff['status'] == 'Cuti' ? 'badge-cuti' : 'badge-nonaktif') ?>">
                                    <?= esc($staff['status']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editStaff(<?= $staff['id'] ?>)"
                                        title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" 
                                        onclick="deleteStaff(<?= $staff['id'] ?>, '<?= esc($staff['nama_lengkap'], 'js') ?>')"
                                        title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data staf</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if (!empty($daftar_staff)): ?>
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid #e0e0e0;">
                <div class="text-muted">
                    <i class="bi bi-info-circle"></i> Menampilkan <?= count($daftar_staff) ?> dari <?= $pager->getTotal() ?> data
                </div>
                <div>
                    <?= $pager->links() ?>
                </div>
            </div>
            <?php endif; ?>
        </div>    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Sistem Gudang Percetakan. All Rights Reserved.</p>
        </div>
    </footer>

<!-- MODAL - Edit Staff -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Data Staf</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('staff/update') ?>" method="post" id="editForm">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="edit_id">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="edit_nip" class="form-label">NIP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nip" name="nip" required>
                        </div>
                        
                        <div class="col-md-8 mb-3">
                            <label for="edit_nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_jabatan" class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_jabatan" name="jabatan" required>
                                <option value="Supervisor Gudang">Supervisor Gudang</option>
                                <option value="Admin Gudang">Admin Gudang</option>
                                <option value="Operator Mesin Cetak">Operator Mesin Cetak</option>
                                <option value="Quality Control">Quality Control</option>
                                <option value="Staff Packing">Staff Packing</option>
                                <option value="Staff Finishing">Staff Finishing</option>
                                <option value="Staff Inventory">Staff Inventory</option>
                                <option value="Operator Mesin Potong">Operator Mesin Potong</option>
                                <option value="Kasir">Kasir</option>
                                <option value="Driver">Driver</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit_no_telepon" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_no_telepon" name="no_telepon" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_alamat" name="alamat" rows="2" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_shift" class="form-label">Shift Kerja <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_shift" name="shift" required>
                                <option value="Pagi">Pagi (07:00 - 15:00)</option>
                                <option value="Siang">Siang (15:00 - 23:00)</option>
                                <option value="Malam">Malam (23:00 - 07:00)</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_status" name="status" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Non-Aktif">Non-Aktif</option>
                                <option value="Cuti">Cuti</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- 7. FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="footer-section">
                    <h5><i class="bi bi-box-seam-fill"></i> Gudang Percetakan</h5>
                    <p class="text-muted">Sistem manajemen staf gudang percetakan yang modern dan efisien untuk meningkatkan produktivitas perusahaan.</p>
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

<!-- Bootstrap 5 JS -->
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

function editStaff(id) {
    fetch('<?= base_url('staff/edit') ?>/' + id)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_nip').value = data.nip;
            document.getElementById('edit_nama_lengkap').value = data.nama_lengkap;
            document.getElementById('edit_jabatan').value = data.jabatan;
            document.getElementById('edit_no_telepon').value = data.no_telepon;
            document.getElementById('edit_alamat').value = data.alamat;
            document.getElementById('edit_shift').value = data.shift;
            document.getElementById('edit_status').value = data.status;
            
            var modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        })
        .catch(error => {
            alert('Error loading data: ' + error);
            console.error(error);
        });
}

function deleteStaff(id, nama) {
    if (confirm('Yakin ingin menghapus data "' + nama + '"?')) {
        // FIX #5: Create form and submit dengan POST method
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('staff/delete') ?>/' + id;
        
        // Add CSRF token
        var csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '<?= csrf_token() ?>';
        csrfInput.value = '<?= csrf_hash() ?>';
        form.appendChild(csrfInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Auto dismiss alerts
setTimeout(function() {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        var bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    });
}, 5000);
</script>
</body>
</html>
