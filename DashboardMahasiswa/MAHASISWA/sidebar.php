<?php 
include '../../Style/sidebar_style.php';
/** @var mysqli $conn **/ 

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$idMhs = $_SESSION['id_user'] ?? 0;

$isStaffPembuat = isset($_SESSION['is_staff_pembuat']) && $_SESSION['is_staff_pembuat'] === true;


// $cekPanitia = mysqli_query($conn, "SELECT id_acara FROM panitia WHERE idMhs = '$idMhs' AND status_seleksi = 'Diterima'");
// $isPanitia = mysqli_num_rows($cekPanitia) > 0;

// $queryCek = "SELECT t.id_trsAcara 
//              FROM peserta p 
//              LEFT JOIN transaksi_acara t ON p.id_acara = t.id_trsAcara 
//              WHERE p.idMhs = '$idMhs' 
//              AND t.tanggal_selesai < NOW() 
//              AND p.sudah_feedback = FALSE";
// $adaAcaraSelesai = mysqli_num_rows(mysqli_query($conn, $queryCek)) > 0;


$notifAcaraSaya = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi_acara WHERE idMhs = '$idMhs' AND status LIKE 'Pending%'"));
?>

<div class="sidebar d-flex flex-column shadow">
    <div class="brand fs-4">
        <i style="color: #a286f4;"></i> EVORIA
    </div>
    
    <div class="text-secondary small px-3 mt-3 mb-1" style="font-size: 0.65rem; letter-spacing: 1px;">MENU UTAMA</div>
    <nav class="nav flex-column">
        <!-- DASHBOARD -->
        <a class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>" 
           href="dashboard.php?page=dashboard">
            <i class="fa fa-gauge-high me-2"></i> Dashboard
        </a>
        
        <div class="menu-label">Proposal Acara</div>
        <a class="nav-link <?= ($page == 'proposal' || $page == 'proposal_create' || $page == 'proposal_detail') ? 'active' : '' ?>" 
           href="dashboard.php?page=proposal">
            <i class="fa fa-file-alt me-2"></i> Proposal Acara
            <?php if ($notifAcaraSaya > 0 && $isStaffPembuat): ?>
                <span class="badge bg-danger rounded-pill ms-1" style="font-size: 8px;"><?= $notifAcaraSaya ?></span>
            <?php endif; ?>
        </a>
        <?php if ($isStaffPembuat): ?>
            <div class="menu-label">Kelola Acara</div>
            
            <a class="nav-link <?= ($page == 'proposal_create') ? 'active' : '' ?>" 
               href="dashboard.php?page=proposal_create">
                <i class="fa fa-calendar-plus me-2"></i> Buat Acara
            </a>
            
            <a class="nav-link <?= ($page == 'proposal') ? 'active' : '' ?>" 
               href="dashboard.php?page=proposal">
                <i class="fa fa-list me-2"></i> Daftar Acara Saya
            </a>
            
            <div class="menu-label-disabled">Tidak Tersedia (Staff)</div>
            <a class="nav-link disabled-menu" href="#" onclick="return false;">
                <i class="fa fa-users me-2"></i> Daftar Panitia
                <span class="badge-disabled">DINONAKTIFKAN</span>
            </a>
            <a class="nav-link disabled-menu" href="#" onclick="return false;">
                <i class="fa fa-ticket me-2"></i> Daftar Peserta
                <span class="badge-disabled">DINONAKTIFKAN</span>
            </a>
            
        <?php else: ?>
            <div class="menu-label">Pendaftaran</div>
            
            <a class="nav-link <?= ($page == 'daftar_panitia') ? 'active' : '' ?>" 
               href="dashboard.php?page=daftar_panitia">
                <i class="fa fa-users me-2"></i> Daftar Panitia
            </a>
            
            <a class="nav-link <?= ($page == 'daftar_peserta') ? 'active' : '' ?>" 
               href="dashboard.php?page=daftar_peserta">
                <i class="fa fa-ticket me-2"></i> Daftar Peserta
            </a>
        <?php endif; ?>
    </nav>
    
    <div class="login-as">
        <small>Login sebagai:</small><br>
        <strong><?= $isStaffPembuat ? 'Staff' : 'Mahasiswa' ?></strong>
        <br>
        <small><?= $_SESSION['nama'] ?? '' ?></small>
        <?php if ($isStaffPembuat): ?>
            <br><small style="color: #a286f4;"><i class="fa fa-lock me-1"></i> Pembuat Acara</small>
        <?php endif; ?>
    </div>
</div>