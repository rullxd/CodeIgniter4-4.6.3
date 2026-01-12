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
        * {
            font-family: 'Poppins', sans-serif;
        }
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
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(20deg) scale(1.1);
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
    <!-- NAVBAR -->
    <?= view('components/navbar'); ?>

    <!-- Theme Toggle Button - Removed (now in navbar) -->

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
            <form action="<?= base_url('/user/update') ?>" method="post" id="editForm">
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
