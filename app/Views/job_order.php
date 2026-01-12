<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Order - Sistem Manajemen Gudang Percetakan</title>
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
        .badge-finishing {
            background: #6f42c1;
            color: white;
        }
        .badge-selesai {
            background: #198754;
            color: white;
        }
        .badge-dibatalkan {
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
                    <h1><i class="bi bi-briefcase-fill"></i> Manajemen Job Order</h1>
                    <p style="margin: 0; opacity: 0.9;">Kelola pesanan produksi percetakan Anda</p>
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
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #ffc107;"><?= $job_menunggu ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-clock-history"></i> Menunggu</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #0dcaf0;"><?= $job_proses ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-arrow-repeat"></i> Proses</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #6f42c1;"><?= $job_finishing ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-bookmarks-fill"></i> Finishing</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #198754;"><?= $job_selesai ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-check-circle-fill"></i> Selesai</div>
                </div>
            </div>
        </div>

        <!-- FORM BUAT JOB ORDER -->
        <div class="form-section">
            <h5><i class="bi bi-plus-circle"></i> Buat Job Order Baru</h5>
            <form action="<?= site_url('job-order/simpan'); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nomor_jo" class="form-label">Nomor Job Order</label>
                        <input type="text" class="form-control" id="nomor_jo" name="nomor_jo" placeholder="Misal: JO-2024-001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="klien" class="form-label">Klien/Customer</label>
                        <input type="text" class="form-control" id="klien" name="klien" placeholder="Nama perusahaan klien" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_pekerjaan" class="form-label">Nama Pekerjaan</label>
                        <input type="text" class="form-control" id="nama_pekerjaan" name="nama_pekerjaan" placeholder="Deskripsi pekerjaan" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tipe_cetak" class="form-label">Tipe Cetak</label>
                        <input type="text" class="form-control" id="tipe_cetak" name="tipe_cetak" placeholder="Misal: 4 Warna, Digital" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="jumlah_cetak" class="form-label">Jumlah (lembar)</label>
                        <input type="number" class="form-control" id="jumlah_cetak" name="jumlah_cetak" placeholder="0" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="ukuran" class="form-label">Ukuran</label>
                        <input type="text" class="form-control" id="ukuran" name="ukuran" placeholder="Misal: A4, 21x30" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="tgl_deadline" class="form-label">Deadline</label>
                        <input type="date" class="form-control" id="tgl_deadline" name="tgl_deadline" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Menunggu">Menunggu</option>
                            <option value="Sedang Proses">Sedang Proses</option>
                            <option value="Finishing">Finishing</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="mesin_id" class="form-label">Mesin Percetakan</label>
                        <select class="form-select" id="mesin_id" name="mesin_id">
                            <option value="">-- Pilih Mesin (Opsional) --</option>
                            <?php foreach ($list_mesin as $mesin): ?>
                            <option value="<?= $mesin['id']; ?>"><?= htmlspecialchars($mesin['nama_mesin']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="staff_id" class="form-label">Operator/Staf</label>
                        <select class="form-select" id="staff_id" name="staff_id">
                            <option value="">-- Pilih Staf (Opsional) --</option>
                            <?php foreach ($list_staff as $staff): ?>
                            <option value="<?= $staff['id']; ?>"><?= htmlspecialchars($staff['nama_lengkap']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="biaya_produksi" class="form-label">Biaya Produksi (Rp)</label>
                        <input type="number" class="form-control" id="biaya_produksi" name="biaya_produksi" placeholder="0" value="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <input type="text" class="form-control" id="keterangan" name="keterangan" placeholder="Catatan tambahan">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Pekerjaan</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Detail pekerjaan yang lebih lengkap"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-custom"><i class="bi bi-plus-lg"></i> Buat Job Order</button>
                        <button type="reset" class="btn btn-secondary ms-2"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- PENCARIAN & FILTER -->
        <div class="form-section">
            <h5><i class="bi bi-funnel"></i> Pencarian & Filter</h5>
            <form method="GET" action="<?= site_url('job-order'); ?>" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Cari No. JO, nama pekerjaan, atau klien..." value="<?= $search; ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">-- Semua Status --</option>
                        <option value="Menunggu" <?= $status_filter === 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="Sedang Proses" <?= $status_filter === 'Sedang Proses' ? 'selected' : ''; ?>>Sedang Proses</option>
                        <option value="Finishing" <?= $status_filter === 'Finishing' ? 'selected' : ''; ?>>Finishing</option>
                        <option value="Selesai" <?= $status_filter === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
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
                    <a href="<?= site_url('job-order'); ?>" class="btn btn-secondary w-100 mt-2"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>

        <!-- TABEL DATA JOB ORDER -->
        <div class="table-section">
            <h5><i class="bi bi-table"></i> Daftar Job Order</h5>
            <div class="table-responsive">
                <table class="table table-hover table-data">
                    <thead>
                        <tr>
                            <th>No. Job Order</th>
                            <th>Klien</th>
                            <th>Nama Pekerjaan</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daftar_jobs)): ?>
                        <?php foreach ($daftar_jobs as $job): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($job['nomor_jo']); ?></strong></td>
                            <td><?= htmlspecialchars($job['klien']); ?></td>
                            <td><?= htmlspecialchars(substr($job['nama_pekerjaan'], 0, 30)); ?></td>
                            <td><?= date('d M Y', strtotime($job['tgl_deadline'])); ?></td>
                            <td>
                                <?php 
                                $statusClass = match($job['status']) {
                                    'Menunggu' => 'badge-menunggu',
                                    'Sedang Proses' => 'badge-proses',
                                    'Finishing' => 'badge-finishing',
                                    'Selesai' => 'badge-selesai',
                                    'Dibatalkan' => 'badge-dibatalkan',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge badge-status <?= $statusClass; ?>">
                                    <?= htmlspecialchars($job['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editJob(<?= $job['id'] ?>)"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="<?= site_url('job-order/delete/' . $job['id']); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus job order <?= esc($job['nomor_jo'], 'js') ?>?');">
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
                                <p class="mt-2">Belum ada job order</p>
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
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Job Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" action="<?= site_url('job-order/update'); ?>" method="POST">
                    <?= csrf_field(); ?>
                    <input type="hidden" id="editId" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNomorJo" class="form-label">Nomor Job Order <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNomorJo" name="nomor_jo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="editStatus" name="status" required>
                                    <option value="Menunggu">Menunggu</option>
                                    <option value="Sedang Proses">Sedang Proses</option>
                                    <option value="Finishing">Finishing</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Dibatalkan">Dibatalkan</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNamaPekerjaan" class="form-label">Nama Pekerjaan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNamaPekerjaan" name="nama_pekerjaan" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editKlien" class="form-label">Klien</label>
                                <input type="text" class="form-control" id="editKlien" name="klien">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editDeskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="editDeskripsi" name="deskripsi" rows="2"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editMesin" class="form-label">Mesin</label>
                                <select class="form-select" id="editMesin" name="mesin_id">
                                    <option value="">-- Pilih Mesin --</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editStaff" class="form-label">Staff</label>
                                <select class="form-select" id="editStaff" name="staff_id">
                                    <option value="">-- Pilih Staff --</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editTglDeadline" class="form-label">Deadline <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="editTglDeadline" name="tgl_deadline" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editBiayaProduksi" class="form-label">Biaya Produksi</label>
                                <input type="number" class="form-control" id="editBiayaProduksi" name="biaya_produksi" min="0" step="0.01">
                            </div>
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

        function editJob(id) {
            fetch('<?= base_url('job-order/edit') ?>/' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('editId').value = data.id;
                    document.getElementById('editNomorJo').value = data.nomor_jo;
                    document.getElementById('editNamaPekerjaan').value = data.nama_pekerjaan;
                    document.getElementById('editDeskripsi').value = data.deskripsi || '';
                    document.getElementById('editKlien').value = data.klien || '';
                    document.getElementById('editTglDeadline').value = data.tgl_deadline || '';
                    document.getElementById('editStatus').value = data.status;
                    document.getElementById('editMesin').value = data.mesin_id || '';
                    document.getElementById('editStaff').value = data.staff_id || '';
                    document.getElementById('editBiayaProduksi').value = data.biaya_produksi || '';
                    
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
