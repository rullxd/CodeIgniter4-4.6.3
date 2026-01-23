<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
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
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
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
    .badge-menunggu { background: #ffc107; color: #000; }
    .badge-proses { background: #0dcaf0; color: #000; }
    .badge-selesai { background: #198754; color: white; }
    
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
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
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
</script>
<?= $this->endSection() ?>
