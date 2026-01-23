<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?? 'Dashboard' ?> - Sistem Gudang Percetakan</title>
    
    <!-- External CSS -->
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

        * { font-family: 'Poppins', sans-serif; }
        
        body {
            background: var(--light-bg);
            color: var(--text-color);
            padding-bottom: 100px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Common Components */
        .stat-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
        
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

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            text-align: center;
        }
        .social-icons a {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px;
            background: rgba(255,255,255,0.1); border-radius: 50%;
            color: white; text-decoration: none; transition: all 0.3s ease;
            margin-right: 10px;
        }
        .social-icons a:hover { background: rgba(255,255,255,0.2); transform: translateY(-3px); }
    </style>
    
    <?= $this->renderSection('styles') ?>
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

    <!-- ALERT SYSTEM -->
    <div class="container mt-4">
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
    <?= $this->renderSection('content') ?>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="row text-start">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-box-seam-fill"></i> Gudang Percetakan</h5>
                    <p class="text-white-50">Sistem manajemen gudang percetakan yang modern dan efisien.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Menu Cepat</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= site_url('dashboard') ?>" class="text-white-50 text-decoration-none">Dashboard</a></li>
                        <li><a href="<?= site_url('job-order') ?>" class="text-white-50 text-decoration-none">Job Order</a></li>
                        <li><a href="<?= site_url('inventori') ?>" class="text-white-50 text-decoration-none">Inventori</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled text-white-50">
                        <li><i class="bi bi-geo-alt-fill me-2"></i> Jl. Percetakan No. 123, Jakarta</li>
                        <li><i class="bi bi-telephone-fill me-2"></i> (021) 1234-5678</li>
                        <li><i class="bi bi-envelope-fill me-2"></i> info@gudangpercetakan.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-top border-secondary pt-3 mt-3">
                <p class="mb-0 small text-white-50">&copy; 2026 Gudang Percetakan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- EXTERNAL JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- THEME & UTILS JS -->
    <script>
        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        // Initialize theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
        
        if(themeToggle) {
            themeToggle.addEventListener('click', function(e) {
                e.preventDefault();
                const currentTheme = html.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme);
            });
        }
        
        function updateThemeIcon(theme) {
            if(!themeToggle) return;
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

        // Auto-dismiss alerts
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(al => new bootstrap.Alert(al).close());
            }, 5000);
        });
    </script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
