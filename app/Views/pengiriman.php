<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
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
                        <label for="driver_nama" class="form-label">Nama Driver</label>
                        <input type="text" class="form-control" id="driver_nama" name="driver_nama" placeholder="Nama driver pengiriman" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="driver_telepon" class="form-label">No. Telepon Driver</label>
                        <input type="tel" class="form-control" id="driver_telepon" name="driver_telepon" placeholder="Nomor telepon driver" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="no_kendaraan" class="form-label">No. Plat Kendaraan</label>
                        <input type="text" class="form-control" id="no_kendaraan" name="no_kendaraan" placeholder="Misal: AB 1234 CD">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="alamat_tujuan" class="form-label">Alamat Tujuan</label>
                        <input type="text" class="form-control" id="alamat_tujuan" name="alamat_tujuan" placeholder="Alamat lengkap tujuan pengiriman" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="penerima_nama" class="form-label">Nama Penerima</label>
                        <input type="text" class="form-control" id="penerima_nama" name="penerima_nama" placeholder="Nama orang yang menerima">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="catatan_pengiriman" class="form-label">Catatan Pengiriman</label>
                        <textarea class="form-control" id="catatan_pengiriman" name="catatan_pengiriman" rows="2" placeholder="Catatan tambahan tentang pengiriman"></textarea>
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
                            <td><?= htmlspecialchars($pg['driver_nama'] ?? '-'); ?></td>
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
                                <label for="editDriverNama" class="form-label">Nama Driver <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editDriverNama" name="driver_nama" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editDriverTelepon" class="form-label">No. Telp Driver <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editDriverTelepon" name="driver_telepon" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editNoKendaraan" class="form-label">No. Plat Kendaraan</label>
                                <input type="text" class="form-control" id="editNoKendaraan" name="no_kendaraan">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editAlamatTujuan" class="form-label">Alamat Tujuan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editAlamatTujuan" name="alamat_tujuan" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editPenerimaNama" class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" id="editPenerimaNama" name="penerima_nama">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editCatatan" class="form-label">Catatan Pengiriman</label>
                            <textarea class="form-control" id="editCatatan" name="catatan_pengiriman" rows="3"></textarea>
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
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .hero-section {
        background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
        color: white;
        padding: 40px 0;
        margin-bottom: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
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
    .form-label { font-weight: 600; color: #1e3c72; margin-bottom: 8px; }
    .form-control, .form-select { border: 1px solid #ddd; border-radius: 8px; padding: 10px 15px; font-size: 0.95rem; }
    .form-control:focus, .form-select:focus { border-color: #7e22ce; box-shadow: 0 0 0 0.2rem rgba(126, 34, 206, 0.25); }
    .table-section {
        background: white;
        border-radius: 10px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    .table-data { font-size: 0.95rem; }
    .table-data thead { background: #f8f9fa; border-bottom: 2px solid #e0e0e0; }
    .table-data th { font-weight: 600; color: #1e3c72; padding: 15px; }
    .table-data td { padding: 12px 15px; border-bottom: 1px solid #e0e0e0; vertical-align: middle; }
    .table-data tbody tr:hover { background: #f8f9fa; }
    .badge-status { font-size: 0.8rem; padding: 5px 10px; font-weight: 500; }
    .badge-menunggu { background: #ffc107; color: #000; }
    .badge-proses { background: #0dcaf0; color: #000; }
    .badge-terima { background: #198754; color: white; }
    .badge-kembali { background: #dc3545; color: white; }
    .modal-content { border: none; border-radius: 10px; }
    .modal-header { background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%); color: white; }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function editPengiriman(id) {
        fetch('<?= base_url('pengiriman/edit') ?>/' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editId').value = data.id;
                document.getElementById('editNomorPengiriman').value = data.nomor_pengiriman;
                document.getElementById('editDriverNama').value = data.driver_nama;
                document.getElementById('editDriverTelepon').value = data.driver_telepon || '';
                document.getElementById('editNoKendaraan').value = data.no_kendaraan || '';
                document.getElementById('editAlamatTujuan').value = data.alamat_tujuan || '';
                document.getElementById('editPenerimaNama').value = data.penerima_nama || '';
                document.getElementById('editStatus').value = data.status;
                document.getElementById('editCatatan').value = data.catatan_pengiriman || '';
                
                var modal = new bootstrap.Modal(document.getElementById('modalEdit'));
                modal.show();
            })
            .catch(error => {
                alert('Error mengambil data: ' + error);
                console.error(error);
            });
    }
</script>
<?= $this->endSection() ?>
