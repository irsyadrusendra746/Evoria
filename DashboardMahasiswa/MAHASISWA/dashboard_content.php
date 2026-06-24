<?php
/** @var mysqli $conn **/
$idMhs = $_SESSION['id_user'] ?? 0;
$isStaffPembuat = isset($_SESSION['is_staff_pembuat']) && $_SESSION['is_staff_pembuat'] === true;

// STATISTIK
$totalAcara = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi_acara WHERE status = 'Disetujui'"));
$totalAcaraSaya = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi_acara WHERE idMhs = '$idMhs'"));
$totalPending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM transaksi_acara WHERE status LIKE 'Pending%'"));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold" style="color: #2d1b4e;">Dashboard Mahasiswa</h1>
        <p class="text-secondary">Welcome To EVORIA, <?= $_SESSION['nama'] ?? 'Mahasiswa' ?>!</p>
    </div>
</div>

<!-- WELCOME -->
<div class="alert bg-white shadow-sm border-0 py-4 px-4 mt-0 rounded-4" style="border-left: 5px solid #a286f4 !important;">
    <div class="d-flex align-items-center">
        <div class="me-3 fs-3" style="color: #a286f4;">
            <i class="fa-solid fa-circle-user"></i>
        </div>
        <div>
            <h5 class="fw-bold mb-1" style="color: #2d1b4e;">
                Halo, <?= $_SESSION['nama'] ?? 'Mahasiswa' ?>!
            </h5>
            <div>
                <span class="badge <?= $isStaffPembuat ? 'bg-info' : 'bg-primary' ?> px-3 py-2 fs-6">
                    <?= $isStaffPembuat ? 'Staff' : 'Mahasiswa' ?>
                </span>
                <span class="text-secondary d-block mt-2">
                    <?php if ($isStaffPembuat): ?>
                        Anda adalah Staff (Pembuat Acara). Anda bisa membuat dan mengelola acara.
                    <?php else: ?>
                        Anda adalah Mahasiswa. Anda bisa mendaftar sebagai panitia atau peserta.
                    <?php endif; ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- STATISTIK -->
<div class="row g-4 mt-2">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: #e8dff5; color: #2d1b4e;">
                        <i class="fa fa-calendar-check"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary mb-0 small">Total Acara</h6>
                        <h3 class="fw-bold mb-0" style="color: #2d1b4e;"><?= $totalAcara ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: #fff3cd; color: #856404;">
                        <i class="fa fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary mb-0 small">Pending Approval</h6>
                        <h3 class="fw-bold mb-0" style="color: #2d1b4e;"><?= $totalPending ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php if ($isStaffPembuat): ?>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 stat-card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="stat-icon me-3" style="background: #d4edda; color: #155724;">
                        <i class="fa fa-list"></i>
                    </div>
                    <div>
                        <h6 class="text-secondary mb-0 small">Acara Saya</h6>
                        <h3 class="fw-bold mb-0" style="color: #2d1b4e;"><?= $totalAcaraSaya ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="mt-5">
    <?php 
    $base_url = 'dashboard.php';
    include '../../components/ProposalAcara/index.php'; 
    ?>
</div>