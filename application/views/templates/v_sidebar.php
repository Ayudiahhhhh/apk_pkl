<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard'); ?>">
        <div class="sidebar-brand-icon mr-2">
            <img src="<?= base_url('assets/img/logo-pt.png'); ?>" alt="PMA Logo" class="img-fluid rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid rgba(255,255,255,0.2);" 
                 onerror="this.onerror=null; this.src='<?= base_url('assets/img/undraw_profile.svg'); ?>';">
        </div>
        <div class="sidebar-brand-text mx-2">PMA</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">



    <!-- Divider -->
    <hr class="sidebar-divider">

    <?php 
    $level = $this->session->userdata('level'); 
    // Debug: tampilkan level untuk troubleshooting
    // echo "<!-- DEBUG: Level = " . ($level ? $level : 'NULL') . " -->";
    
    // Helper function untuk menentukan active state
    $current_controller = $this->uri->segment(1);
    $current_method = $this->uri->segment(2);
    ?>

    <?php if ($level === 'dropping' || (isset($section) && $section === 'dropping')): ?>
        
        <!-- Menu untuk role Dropping -->
        <div class="sidebar-heading">Dashboard</div>
        <li class="nav-item <?php if ($current_controller === 'dashboard') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('dashboard'); ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <div class="sidebar-heading">Produk</div>
        <li class="nav-item <?php if ($current_controller === 'toko') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('toko'); ?>">
                <i class="fas fa-store"></i>
                <span>Toko</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'jenis') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('jenis'); ?>">
                <i class="fas fa-tags"></i>
                <span>Jenis Produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'barang') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('barang'); ?>">
                <i class="fas fa-boxes"></i>
                <span>Data produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'keluar') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('keluar'); ?>">
                <i class="fas fa-truck-loading"></i>
                <span>pengeluaran</span>
            </a>
        </li>
    <?php elseif ($level === 'sales' || (isset($section) && $section === 'sales')): ?>
       
        <!-- Menu untuk role Sales -->
        <div class="sidebar-heading">Dashboard</div>
        <li class="nav-item <?php if ($current_controller === 'dashboard') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('dashboard'); ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <div class="sidebar-heading">Produk</div>
        <li class="nav-item <?php if ($current_controller === 'toko') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('toko'); ?>">
                <i class="fas fa-store"></i>
                <span>Toko</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'jenis') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('jenis'); ?>">
                <i class="fas fa-tags"></i>
                <span>Jenis Produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'barang') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('barang'); ?>">
                <i class="fas fa-boxes"></i>
                <span>Data produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'keluar') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('keluar'); ?>">
                <i class="fas fa-truck-loading"></i>
                <span>pengeluaran</span>
            </a>
        </li>
    <?php elseif ($level === 'kepala_gudang' || (isset($section) && $section === 'kepala_gudang')): ?>
        
        <!-- Menu untuk role Kepala Gudang -->
        <div class="sidebar-heading">Dashboard</div>
        <li class="nav-item <?php if ($current_controller === 'dashboard') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('dashboard'); ?>">
                <i class="fas fa-warehouse"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <div class="sidebar-heading">Produk</div>
        <li class="nav-item <?php if ($current_controller === 'barang') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('barang'); ?>">
                <i class="fas fa-boxes"></i>
                <span>Data produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'toko') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('toko'); ?>">
               <i class="fas fa-store"></i>
                <span>Toko</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'jenis') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('jenis'); ?>">
                <i class="fas fa-boxes"></i>
                <span>Jenis produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'masuk') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('masuk'); ?>">
                <i class="fas fa-box-open"></i>
                <span>Produk Masuk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'keluar') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('keluar'); ?>">
                <i class="fas fa-dolly"></i>
                <span>Produk Keluar</span>
            </a>
        </li>
    <?php else: ?>

        <!-- Admin: tampilkan menu lengkap -->
        <div class="sidebar-heading">Dashboard</div>
        <li class="nav-item <?php if ($current_controller === 'dashboard' || $current_controller === '' || $current_controller === null) echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('dashboard'); ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Member</div>
        <li class="nav-item <?php if ($current_controller === 'usr' || $current_controller === 'user') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('user'); ?>">
                <i class="fas fa-fw fa-users"></i>
                <span>Data User</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Produk</div>
        <li class="nav-item <?php if ($current_controller === 'barang') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('barang'); ?>">
                <i class="fas fa-fw fa-box"></i>
                <span>Data Produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'jenis') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('jenis'); ?>">
                <i class="fas fa-fw fa-tags"></i>
                <span>Jenis Produk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'masuk') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('masuk'); ?>">
                <i class="fas fa-box-open"></i>
                <span>Produk Masuk</span>
            </a>
        </li>
        <li class="nav-item <?php if ($current_controller === 'keluar') echo 'active'; ?>">
            <a class="nav-link" href="<?= base_url('keluar'); ?>">
                <i class="fas fa-dolly"></i>
                <span>Produk Keluar</span>
            </a>
        </li>
    <?php endif; ?>
    
    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Sidebar -->