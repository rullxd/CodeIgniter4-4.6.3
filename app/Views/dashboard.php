<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?? 'Dashboard' ?> - Sistem Manajemen Gudang Percetakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/theme.css'); ?>">
    <style>
        :root {
            --primary-color: #1e3c72;
            --secondary-color: #7e22ce;
            --accent-color: #00d4ff;
            --success-color: #198754;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #0dcaf0;
            --light-bg: #f8f9fa;
            --card-bg: white;
            --text-color: #333;
            --border-color: #e0e0e0;
        }

        [data-theme="dark"] {
            --primary-color: #1e3c72;
            --secondary-color: #9c3fe4;
            --accent-color: #00d4ff;
            --success-color: #28a745;
            --danger-color: #ff6b6b;
            --warning-color: #ffa94d;
            --info-color: #4ecdc4;
            --light-bg: #1a1a1a;
            --card-bg: #2d2d2d;
            --text-color: #e0e0e0;
            --border-color: #444;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: var(--light-bg);
            color: var(--text-color);
            padding-bottom: 100px;
            transition: background 0.3s ease, color 0.3s ease;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 40px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            border-radius: 15px;
        }
        .hero-section h1 {
            font-weight: 700;
            margin-bottom: 10px;
            animation: fadeInUp 0.6s ease;
        }
        .stat-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .stat-card .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card .stat-label {
            color: var(--text-color);
            font-size: 0.95rem;
            margin-top: 10px;
            font-weight: 500;
            opacity: 0.8;
        }
        .stat-icon {
            font-size: 2rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
        }
        .recent-section {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
        }
        .recent-section h5 {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border-color);
        }
        .table-recent {
            font-size: 0.9rem;
            color: var(--text-color);
        }
        .table-recent thead {
            background: var(--light-bg);
            border-top: 1px solid var(--border-color);
            border-bottom: 2px solid #e0e0e0;
        }
        .table-recent th {
            font-weight: 600;
            color: #1e3c72;
            padding: 15px;
        }
        .table-recent td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }
        .table-recent tbody tr:hover {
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
        .badge-selesai {
            background: #198754;
            color: white;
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
        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
            animation: slideInDown 0.4s ease;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        .alert-warning {
            background: #fff3cd;
            color: #856404;
        }
        .footer {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            text-align: center;
        }
        .module-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .module-card .module-icon {
            font-size: 2.5rem;
            color: #7e22ce;
            margin-bottom: 10px;
        }
        .module-card .module-name {
            font-weight: 600;
            color: #1e3c72;
        }
        .module-card .module-desc {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
    <div style="background: var(--card-bg); padding: 15px 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="bi bi-building" style="font-size: 1.8rem; color: var(--secondary-color);"></i>
                        <div>
                            <h5 style="margin: 0; color: var(--primary-color); font-weight: 700;">Gudang Percetakan</h5>
                            <small style="color: var(--text-color); opacity: 0.7;">Sistem Manajemen Terintegrasi</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <span style="color: var(--text-color); font-size: 0.9rem; opacity: 0.8;">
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
                    <h1><i class="bi bi-speedometer2"></i> Dashboard Sistem</h1>
                    <p style="margin: 0; opacity: 0.9;">Pantau semua operasi gudang percetakan Anda dalam satu tempat</p>
                </div>
                <div class="col-md-4 text-end">
                    <div style="font-size: 3rem; opacity: 0.2;">
                        <i class="bi bi-speedometer2"></i>
                    </div>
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
        <!-- STATISTIK UTAMA -->
        <div class="row mb-5">
            <div class="col-md-2 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-value"><?= $total_staff ?? 0; ?></div>
                    <div class="stat-label">Total Staf</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="stat-value"><?= $staff_aktif ?? 0; ?></div>
                    <div class="stat-label">Staf Aktif</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-printer-fill"></i>
                    </div>
                    <div class="stat-value"><?= $total_mesin ?? 0; ?></div>
                    <div class="stat-label">Total Mesin</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <div class="stat-value"><?= $mesin_baik ?? 0; ?></div>
                    <div class="stat-label">Mesin Baik</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div class="stat-value"><?= $total_bahan ?? 0; ?></div>
                    <div class="stat-label">Item Stok</div>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #dc3545;">
                        <?= $stok_rendah ?? 0; ?>
                    </div>
                    <div class="stat-label">Stok Rendah</div>
                </div>
            </div>
        </div>

        <!-- STATISTIK PRODUKSI -->
        <div class="row mb-5">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-value" style="color: #ffc107;"><?= $job_menunggu ?? 0; ?></div>
                    <div class="stat-label">Job Menunggu</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="stat-value" style="color: #0dcaf0;"><?= $job_proses ?? 0; ?></div>
                    <div class="stat-label">Job Proses</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-square-fill"></i>
                    </div>
                    <div class="stat-value" style="color: #198754;"><?= $job_selesai ?? 0; ?></div>
                    <div class="stat-label">Job Selesai</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="stat-value" style="color: #6f42c1;"><?= $pengiriman_proses ?? 0; ?></div>
                    <div class="stat-label">Pengiriman</div>
                </div>
            </div>
        </div>

        <!-- VISUAL CHARTS -->
        <div class="row mb-5">
            <div class="col-md-6 mb-3">
                <div class="recent-section">
                    <h5><i class="bi bi-graph-up"></i> Status Job Order</h5>
                    <canvas id="jobStatusChart" height="140"></canvas>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="recent-section">
                    <h5><i class="bi bi-pie-chart"></i> Status Pengiriman</h5>
                    <canvas id="shipmentStatusChart" height="140"></canvas>
                </div>
            </div>
        </div>

        <!-- MODUL AKSES CEPAT -->
        <div class="row mb-5">
            <div class="col-12">
                <h5 style="color: #1e3c72; font-weight: 600; margin-bottom: 20px;">Akses Cepat ke Modul</h5>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="<?= site_url('staff'); ?>" class="text-decoration-none">
                    <div class="module-card">
                        <div class="module-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="module-name">Data Staf</div>
                        <div class="module-desc">Kelola data karyawan gudang</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="<?= site_url('mesin'); ?>" class="text-decoration-none">
                    <div class="module-card">
                        <div class="module-icon">
                            <i class="bi bi-printer-fill"></i>
                        </div>
                        <div class="module-name">Mesin Percetakan</div>
                        <div class="module-desc">Monitor kondisi mesin produksi</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="<?= site_url('inventori'); ?>" class="text-decoration-none">
                    <div class="module-card">
                        <div class="module-icon">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <div class="module-name">Inventori</div>
                        <div class="module-desc">Kelola stok bahan baku</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="<?= site_url('job-order'); ?>" class="text-decoration-none">
                    <div class="module-card">
                        <div class="module-icon">
                            <i class="bi bi-briefcase-fill"></i>
                        </div>
                        <div class="module-name">Job Order</div>
                        <div class="module-desc">Kelola produksi percetakan</div>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6">
                <a href="<?= site_url('pengiriman'); ?>" class="text-decoration-none">
                    <div class="module-card">
                        <div class="module-icon">
                            <i class="bi bi-truck"></i>
                        </div>
                        <div class="module-name">Pengiriman</div>
                        <div class="module-desc">Tracking pengiriman hasil cetak</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- JOB ORDER TERBARU -->
        <div class="recent-section">
            <h5><i class="bi bi-briefcase"></i> Job Order Terbaru (Top 5)</h5>
            <div class="table-responsive">
                <table class="table table-hover table-recent">
                    <thead>
                        <tr>
                            <th>No. Job Order</th>
                            <th>Klien</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recent_jobs)): ?>
                        <?php foreach ($recent_jobs as $job): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($job['nomor_jo']); ?></strong></td>
                            <td><?= htmlspecialchars($job['klien']); ?></td>
                            <td>
                                <span style="color: #666;">
                                    <?= date('d M Y', strtotime($job['tgl_deadline'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                $statusClass = match($job['status']) {
                                    'Menunggu' => 'badge-menunggu',
                                    'Sedang Proses' => 'badge-proses',
                                    'Selesai' => 'badge-selesai',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge badge-status <?= $statusClass; ?>">
                                    <?= htmlspecialchars($job['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= site_url('job-order'); ?>" class="btn btn-sm btn-custom">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- PENGIRIMAN TERBARU -->
        <?php if (!empty($recent_shipments)): ?>
        <div class="recent-section">
            <h5><i class="bi bi-truck"></i> Pengiriman Terbaru (Top 5)</h5>
            <div class="table-responsive">
                <table class="table table-hover table-recent">
                    <thead>
                        <tr>
                            <th>No. Pengiriman</th>
                            <th>Driver</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_shipments as $shipment): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($shipment['nomor_pengiriman']); ?></strong></td>
                            <td><?= htmlspecialchars($shipment['driver_nama'] ?? 'N/A'); ?></td>
                            <td>
                                <span style="color: #666;">
                                    <?= date('d M Y', strtotime($shipment['tgl_pengiriman'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                $shipStatusClass = match($shipment['status']) {
                                    'Menunggu' => 'badge-menunggu',
                                    'Dalam Pengiriman' => 'badge-proses',
                                    'Terima Penuh' => 'badge-selesai',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge badge-status <?= $shipStatusClass; ?>">
                                    <?= htmlspecialchars($shipment['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= site_url('pengiriman'); ?>" class="btn btn-sm btn-custom">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chart.js visualizations
        (function() {
            const jobData = {
                labels: ['Menunggu', 'Proses', 'Selesai'],
                datasets: [{
                    label: 'Job Order',
                    data: [
                        <?= (int)($job_menunggu ?? 0); ?>,
                        <?= (int)($job_proses ?? 0); ?>,
                        <?= (int)($job_selesai ?? 0); ?>
                    ],
                    backgroundColor: ['#ffc107', '#0dcaf0', '#198754'],
                    borderColor: ['#e0a800', '#0bb1d3', '#157347'],
                    borderWidth: 1,
                }]
            };
            const shipData = {
                labels: ['Menunggu', 'Dalam Pengiriman', 'Terima Penuh'],
                datasets: [{
                    label: 'Pengiriman',
                    data: [
                        <?= (int)($pengiriman_menunggu ?? 0); ?>,
                        <?= (int)($pengiriman_proses ?? 0); ?>,
                        <?= (int)($pengiriman_selesai ?? 0); ?>
                    ],
                    backgroundColor: ['#ffc107', '#0dcaf0', '#198754'],
                    borderColor: ['#e0a800', '#0bb1d3', '#157347'],
                    borderWidth: 1,
                }]
            };
            const modeDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const gridColor = modeDark ? '#555' : '#ddd';
            const textColor = modeDark ? '#e0e0e0' : '#333';
            const commonOptions = {
                plugins: {
                    legend: { labels: { color: textColor } },
                    tooltip: { enabled: true }
                },
                scales: {
                    x: { grid: { color: gridColor }, ticks: { color: textColor } },
                    y: { grid: { color: gridColor }, ticks: { color: textColor } }
                }
            };
            const jobCtx = document.getElementById('jobStatusChart');
            const shipCtx = document.getElementById('shipmentStatusChart');
            if (jobCtx) new Chart(jobCtx, { type: 'bar', data: jobData, options: commonOptions });
            if (shipCtx) new Chart(shipCtx, { type: 'doughnut', data: shipData, options: { plugins: { legend: { labels: { color: textColor } } } } });
        })();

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

        // Auto-dismiss alerts after 5 seconds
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
