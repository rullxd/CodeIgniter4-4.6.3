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
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?= base_url('css/theme.css'); ?>">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border: none;
            border-radius: 15px;
        }
        .card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(126, 34, 206, 0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="text-white fw-bold"><i class="bi bi-person-plus-fill"></i> Manajemen Data User</h1>
        <p class="text-white">Sistem Informasi Mahasiswa</p>
    </div>

    <!-- Alert Notifikasi -->
    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Form Tambah Data User</h4>
        </div>
        <div class="card-body p-4">
            <form action="<?= base_url('simpan-user') ?>" method="post" id="userForm">
                <?= csrf_field() ?>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="induk" class="form-label fw-bold">No. Induk <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" class="form-control" id="induk" name="induk" placeholder="Masukkan nomor induk" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="nama_lengkap" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="alamat" class="form-label fw-bold">Alamat Rumah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-house-fill"></i></span>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="kota" class="form-label fw-bold">Kota <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                            <input type="text" class="form-control" id="kota" name="kota" placeholder="Masukkan kota" required>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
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
    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('user') ?>" method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Cari induk, nama, alamat, kota..." 
                               value="<?= esc($search ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="kota" class="form-label">Filter Kota</label>
                    <select class="form-select" id="kota" name="kota">
                        <option value="">Semua Kota</option>
                        <?php foreach ($list_kota as $k): ?>
                        <option value="<?= esc($k['Kota']) ?>" <?= ($kota_filter == $k['Kota']) ? 'selected' : '' ?>>
                            <?= esc($k['Kota']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">Per Halaman</label>
                    <select class="form-select" id="per_page" name="per_page">
                        <option value="10" <?= $per_page == 10 ? 'selected' : '' ?>>10</option>
                        <option value="25" <?= $per_page == 25 ? 'selected' : '' ?>>25</option>
                        <option value="50" <?= $per_page == 50 ? 'selected' : '' ?>>50</option>
                        <option value="100" <?= $per_page == 100 ? 'selected' : '' ?>>100</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="<?= base_url('user') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-table"></i> Daftar Mahasiswa Tetap</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="12%">No. Induk</th>
                            <th width="20%">Nama Lengkap</th>
                            <th width="30%">Alamat Rumah</th>
                            <th width="15%">Kota</th>
                            <th width="18%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($daftar_user)): ?>
                        <?php $no = 1 + (($pager->getCurrentPage() - 1) * $per_page); 
                        foreach ($daftar_user as $user): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= esc($user['Induk']) ?></strong></td>
                            <td><?= esc($user['Nama_lengkap']) ?></td>
                            <td><?= esc($user['Alamat']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= esc($user['Kota']) ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" 
                                        onclick="editUser('<?= esc($user['Induk']) ?>')"
                                        title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </button>
                                <a href="<?= base_url('user/delete/' . urlencode($user['Induk'])) ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus data <?= esc($user['Nama_lengkap']) ?>?')"
                                   title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                <p class="text-muted mt-2">Belum ada data user</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if (!empty($daftar_user)): ?>
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Menampilkan <?= count($daftar_user) ?> dari <?= $pager->getTotal() ?> data
                </div>
                <div>
                    <?= $pager->links() ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('user/update') ?>" method="post" id="editForm">
                <?= csrf_field() ?>
                <input type="hidden" name="induk_lama" id="edit_induk_lama">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_induk" class="form-label fw-bold">No. Induk <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                <input type="text" class="form-control" id="edit_induk" name="induk" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="edit_nama_lengkap" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="edit_alamat" class="form-label fw-bold">Alamat Rumah <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-house-fill"></i></span>
                                <textarea class="form-control" id="edit_alamat" name="alamat" rows="2" required></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="edit_kota" class="form-label fw-bold">Kota <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                                <input type="text" class="form-control" id="edit_kota" name="kota" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editUser(induk) {
    // Fetch user data
    fetch('<?= base_url('user/edit') ?>/' + encodeURIComponent(induk))
        .then(response => response.json())
        .then(data => {
            // Fill form
            document.getElementById('edit_induk_lama').value = data.Induk;
            document.getElementById('edit_induk').value = data.Induk;
            document.getElementById('edit_nama_lengkap').value = data.Nama_lengkap;
            document.getElementById('edit_alamat').value = data.Alamat;
            document.getElementById('edit_kota').value = data.Kota;
            
            // Show modal
            var modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        })
        .catch(error => {
            alert('Error loading data');
            console.error(error);
        });
}
</script>
</body>
</html>
