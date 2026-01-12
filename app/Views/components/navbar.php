<!-- NAVBAR COMPONENT - Consistent across all pages -->
<style>
    .navbar-custom {
        background: linear-gradient(135deg, #1e3c72 0%, #7e22ce 100%);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .navbar-custom .nav-link {
        color: rgba(255,255,255,0.8) !important;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    .navbar-custom .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
    }
    .navbar-custom .nav-link.active {
        color: #00d4ff !important;
        font-weight: 600;
    }
    .theme-toggle {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }
    .theme-toggle:hover {
        background: rgba(255,255,255,0.3);
        transform: rotate(180deg);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('dashboard'); ?>" style="color: white; font-size: 1.3rem;">
            <i class="bi bi-speedometer2"></i> Gudang Percetakan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= (current_url() == site_url('dashboard') ? 'active' : ''); ?>" 
                       href="<?= site_url('dashboard'); ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos(current_url(), '/staff') !== false ? 'active' : ''); ?>" 
                       href="<?= site_url('staff'); ?>">
                        <i class="bi bi-people-fill"></i> Data Staf
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos(current_url(), '/mesin') !== false ? 'active' : ''); ?>" 
                       href="<?= site_url('mesin'); ?>">
                        <i class="bi bi-gear-fill"></i> Mesin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos(current_url(), '/inventori') !== false ? 'active' : ''); ?>" 
                       href="<?= site_url('inventori'); ?>">
                        <i class="bi bi-box-seam-fill"></i> Inventori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos(current_url(), '/job-order') !== false ? 'active' : ''); ?>" 
                       href="<?= site_url('job-order'); ?>">
                        <i class="bi bi-briefcase-fill"></i> Job Order
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (strpos(current_url(), '/pengiriman') !== false ? 'active' : ''); ?>" 
                       href="<?= site_url('pengiriman'); ?>">
                        <i class="bi bi-truck"></i> Pengiriman
                    </a>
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
