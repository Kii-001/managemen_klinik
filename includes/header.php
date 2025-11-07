<?php
require_once 'config.php';
$current_file = basename($_SERVER['PHP_SELF']);
?>

<header class="header">
    <nav class="navbar">
        <a href="<?php echo BASE_URL; ?>dashboard.php" class="logo">Klinik Sehat</a>
        
        <div class="nav-links">
            <a href="<?php echo BASE_URL; ?>dashboard.php" 
               class="<?php echo $current_file == 'dashboard.php' ? 'active' : ''; ?>">
               Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>modules/pasien.php" 
               class="<?php echo $current_file == 'pasien.php' ? 'active' : ''; ?>">
               Pasien
            </a>
            <a href="<?php echo BASE_URL; ?>modules/pendaftaran.php" 
               class="<?php echo $current_file == 'pendaftaran.php' ? 'active' : ''; ?>">
               Pendaftaran
            </a>
            <a href="<?php echo BASE_URL; ?>modules/rekam_medis.php" 
               class="<?php echo $current_file == 'rekam_medis.php' ? 'active' : ''; ?>">
               Rekam Medis
            </a>
        </div>
        
        <div class="user-menu">
            <span>Halo, <?php echo $_SESSION['admin_nama']; ?></span>
            <a href="<?php echo BASE_URL; ?>logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </nav>
</header>