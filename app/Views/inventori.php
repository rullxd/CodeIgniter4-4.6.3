<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
    <!-- HERO SECTION -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="bi bi-box-seam-fill"></i> Manajemen Inventori</h1>
                    <p style="margin: 0; opacity: 0.9;">Kelola stok bahan baku percetakan Anda</p>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="container">
        <!-- STATISTIK INVENTORI -->
        <div class="row mb-4">
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value"><?= $total_bahan ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-box-seam-fill"></i> Total Item</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #198754;"><?= count(array_filter($list_bahan ?? [], function($b) { return $b['stok_sekarang'] > $b['stok_minimum']; })); ?></div>
                    <div class="stat-label"><i class="bi bi-check-circle-fill"></i> Stok Aman</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="stat-card">
                    <div class="stat-value" style="color: #dc3545;"><?= $stok_rendah ?? 0; ?></div>
                    <div class="stat-label"><i class="bi bi-exclamation-triangle-fill"></i> Stok Rendah</div>
                </div>
            </div>
        </div>

        <!-- FORM TAMBAH BAHAN -->
        <div class="form-section">
            <h5><i class="bi bi-plus-circle"></i> Tambah Bahan Baku Baru</h5>
            <form action="<?= site_url('inventori/simpan'); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kode_bahan" class="form-label">Kode Bahan</label>
                        <input type="text" class="form-control" id="kode_bahan" name="kode_bahan" placeholder="Misal: BAHAN001" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama_bahan" class="form-label">Nama Bahan</label>
                        <input type="text" class="form-control" id="nama_bahan" name="nama_bahan" placeholder="Misal: Kertas HVS A4" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="satuan" class="form-label">Satuan</label>
                        <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Misal: Rim, kg, Meter" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="stok_awal" class="form-label">Stok Awal</label>
                        <input type="number" class="form-control" id="stok_awal" name="stok_awal" placeholder="0" value="0" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="stok_minimum" class="form-label">Stok Minimum (Alert)</label>
                        <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" placeholder="10" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="harga_satuan" class="form-label">Harga Satuan (Rp)</label>
                        <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" placeholder="0" value="0" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="supplier" class="form-label">Supplier</label>
                        <input type="text" class="form-control" id="supplier" name="supplier" placeholder="Nama supplier" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Habis">Habis</option>
                            <option value="Dipesan">Dipesan</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="2" placeholder="Informasi tambahan tentang bahan"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-custom"><i class="bi bi-plus-lg"></i> Simpan Bahan</button>
                        <button type="reset" class="btn btn-secondary ms-2"><i class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- PENCARIAN & FILTER -->
        <div class="form-section">
            <h5><i class="bi bi-funnel"></i> Pencarian & Filter</h5>
            <form method="GET" action="<?= site_url('inventori'); ?>" class="row g-3">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" placeholder="Cari kode atau nama bahan..." value="<?= $search; ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">-- Semua Status --</option>
                        <option value="Tersedia" <?= $status_filter === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option>
                        <option value="Habis" <?= $status_filter === 'Habis' ? 'selected' : ''; ?>>Habis</option>
                        <option value="Dipesan" <?= $status_filter === 'Dipesan' ? 'selected' : ''; ?>>Dipesan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" name="per_page">
                        <option value="10" <?= $per_page === '10' ? 'selected' : ''; ?>>10 data</option>
                        <option value="25" <?= $per_page === '25' ? 'selected' : ''; ?>>25 data</option>
                        <option value="50" <?= $per_page === '50' ? 'selected' : ''; ?>>50 data</option>
                        <option value="100" <?= $per_page === '100' ? 'selected' : ''; ?>>100 data</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-custom w-100"><i class="bi bi-search"></i> Cari</button>
                    <a href="<?= site_url('inventori'); ?>" class="btn btn-secondary w-100 mt-2"><i class="bi bi-arrow-clockwise"></i> Reset</a>
                </div>
            </form>
        </div>

        <!-- TABEL DATA BAHAN -->
        <div class="table-section">
            <h5><i class="bi bi-table"></i> Daftar Inventori Bahan Baku</h5>
            <p style="color: #666; font-size: 0.9rem;">
                <strong>Total:</strong> <?= $total_bahan; ?> item 
                <?php if ($search || $status_filter): ?>
                    | <strong>Hasil pencarian:</strong> <?= count($list_bahan ?? []); ?> data
                <?php endif; ?>
            </p>
            <div class="table-responsive">
                <table class="table table-hover table-data">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Bahan</th>
                            <th>Stok</th>
                            <th>Min.</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Supplier</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($list_bahan)): ?>
                        <?php foreach ($list_bahan as $bahan): ?>
                        <tr class="<?= ($bahan['stok_sekarang'] <= $bahan['stok_minimum']) ? 'stok-rendah' : ''; ?>">
                            <td><strong><?= htmlspecialchars($bahan['kode_bahan']); ?></strong></td>
                            <td><?= htmlspecialchars($bahan['nama_bahan']); ?></td>
                            <td>
                                <strong><?= number_format((float)$bahan['stok_sekarang'], 0, ',', '.'); ?></strong>
                                <?php if ($bahan['stok_sekarang'] <= $bahan['stok_minimum']): ?>
                                    <span class="badge bg-danger ms-2">RENDAH</span>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format((float)$bahan['stok_minimum'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($bahan['satuan']); ?></td>
                            <td>Rp <?= number_format((float)$bahan['harga_satuan'], 0, ',', '.'); ?></td>
                            <td><?= htmlspecialchars($bahan['supplier']); ?></td>
                            <td>
                                <?php 
                                $statusClass = match($bahan['status']) {
                                    'Tersedia' => 'badge-tersedia',
                                    'Habis' => 'badge-habis',
                                    'Dipesan' => 'badge-dipesan',
                                    default => 'bg-secondary'
                                };
                                ?>
                                <span class="badge badge-status <?= $statusClass; ?>">
                                    <?= htmlspecialchars($bahan['status']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editBahan(<?= $bahan['id'] ?>)"
                                        title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="<?= site_url('inventori/delete/' . $bahan['id']); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus bahan <?= esc($bahan['nama_bahan'], 'js') ?>?');">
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
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Belum ada data bahan baku</p>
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
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEdit" action="<?= site_url('inventori/update'); ?>" method="POST">
                    <?= csrf_field(); ?>
                    <input type="hidden" id="editId" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editKodeBahan" class="form-label">Kode Bahan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editKodeBahan" name="kode_bahan" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editSatuan" class="form-label">Satuan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editSatuan" name="satuan" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editNamaBahan" class="form-label">Nama Bahan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editNamaBahan" name="nama_bahan" required>
                        </div>
                        <div class="mb-3">
                            <label for="editDeskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="editDeskripsi" name="deskripsi" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editStokMinimum" class="form-label">Stok Minimum</label>
                                <input type="number" class="form-control" id="editStokMinimum" name="stok_minimum">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editHarga" class="form-label">Harga Satuan</label>
                                <input type="number" class="form-control" id="editHarga" name="harga_satuan" min="0" step="0.01">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="editSupplier" class="form-label">Supplier</label>
                                <input type="text" class="form-control" id="editSupplier" name="supplier">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="editStatus" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="editStatus" name="status" required>
                                    <option value="Tersedia">Tersedia</option>
                                    <option value="Habis">Habis</option>
                                    <option value="Dipesan">Dipesan</option>
                                </select>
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
    .table-data tbody tr.stok-rendah { background-color: #ffe6e6 !important; }
    .badge-status { font-size: 0.85rem; padding: 5px 12px; font-weight: 500; }
    .badge-tersedia { background: #198754; color: white; }
    .badge-habis { background: #dc3545; color: white; }
    .badge-dipesan { background: #ffc107; color: #000; }
    .modal-content { border: none; border-radius: 10px; }
    .modal-header { background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%); color: white; }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function editBahan(id) {
        fetch('<?= base_url('inventori/edit') ?>/' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editId').value = data.id;
                document.getElementById('editKodeBahan').value = data.kode_bahan;
                document.getElementById('editNamaBahan').value = data.nama_bahan;
                document.getElementById('editDeskripsi').value = data.deskripsi || '';
                document.getElementById('editSatuan').value = data.satuan;
                document.getElementById('editStokMinimum').value = data.stok_minimum || '';
                document.getElementById('editHarga').value = data.harga_satuan || '';
                document.getElementById('editSupplier').value = data.supplier || '';
                document.getElementById('editStatus').value = data.status;
                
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
