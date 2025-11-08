<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-circle mb-2" style="width: 60px; height: 60px; margin: 0 auto; background: var(--primary-orange); color: white; font-size: 24px;">
            GSP
        </div>
        <h5 class="mb-0">Supply Management</h5>
        <small>Sistem Manajemen Nota</small>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="<?php echo BASE_URL; ?>index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="text-white-50" style="pointer-events: none; padding-left: 20px; font-size: 0.85rem; font-weight: bold;">
                <span>NOTA SUPPLY</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/nota/tambah_nota.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'tambah_nota.php') ? 'active' : ''; ?>">
                <i class="bi bi-plus-circle"></i>
                <span>Tambah Nota</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/laporan/laporan_gimbul.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'laporan_gimbul.php') ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text"></i>
                <span>Laporan Gimbul</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/laporan/laporan_rudi.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'laporan_rudi.php') ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text"></i>
                <span>Laporan Rudi Vegetables</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/laporan/laporan_harapan.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'laporan_harapan.php') ? 'active' : ''; ?>">
                <i class="bi bi-file-earmark-text"></i>
                <span>Laporan Harapan Baru</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="text-white-50" style="pointer-events: none; padding-left: 20px; font-size: 0.85rem; font-weight: bold;">
                <span>DETAIL & ANALISIS</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/detail/detail_harian.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'detail_harian.php') ? 'active' : ''; ?>">
                <i class="bi bi-calendar-day"></i>
                <span>Detail Nota Harian</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/detail/detail_periode.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'detail_periode.php') ? 'active' : ''; ?>">
                <i class="bi bi-calendar-range"></i>
                <span>Detail Per Periode</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/harga_selisih/harga_selisih.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'harga_selisih.php') ? 'active' : ''; ?>">
                <i class="bi bi-calculator"></i>
                <span>Harga Selisih</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="text-white-50" style="pointer-events: none; padding-left: 20px; font-size: 0.85rem; font-weight: bold;">
                <span>RETUR & REKAP</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/retur/retur.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'retur.php') ? 'active' : ''; ?>">
                <i class="bi bi-arrow-return-left"></i>
                <span>Retur Barang</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/rekap/gsp_rekap.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'gsp_rekap.php') ? 'active' : ''; ?>">
                <i class="bi bi-graph-up"></i>
                <span>GSP Rekap</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="text-white-50" style="pointer-events: none; padding-left: 20px; font-size: 0.85rem; font-weight: bold;">
                <span>MASTER DATA</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/master/barang.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'barang.php') ? 'active' : ''; ?>">
                <i class="bi bi-box-seam"></i>
                <span>Master Barang</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>pages/master/sppg.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'sppg.php') ? 'active' : ''; ?>">
                <i class="bi bi-building"></i>
                <span>Master SPPG</span>
            </a>
        </li>
    </ul>
</div>

<!-- Main Content Wrapper -->
<div class="main-content" id="mainContent">
