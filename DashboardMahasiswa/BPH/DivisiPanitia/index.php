<?php
include '../../Config/koneksi.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold" style="color:#2d1b4e;">Divisi Panitia</h2>
        <p class="text-secondary small">
            Kelola data divisi panitia Event Organizer
        </p>
    </div>

    <a href="dashboard.php?page=divisi_create"
       class="btn btn-purple rounded-pill px-4">
       <i class="fa fa-plus me-2"></i>
       Tambah Divisi
    </a>
</div>

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0" style="color:#2d1b4e;">
            <i class="fa fa-list me-2"></i>
            Daftar Divisi Panitia
        </h5>

        <span class="badge bg-purple rounded-pill px-3 py-2">
            Total:
            <?= mysqli_num_rows(mysqli_query($conn,"SELECT * FROM divisipanitia")) ?>
            Data
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead class="table-dark">
                <tr>
                    <th>ID Divisi</th>
                    <th>Nama Divisi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $query = mysqli_query($conn,"
                SELECT * FROM divisipanitia
                ORDER BY id_divisi ASC
            ");

            if(mysqli_num_rows($query) > 0):
                while($row = mysqli_fetch_array($query)):
            ?>

                <tr>
                    <td class="fw-bold">
                        <?= htmlspecialchars($row['id_divisi']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['namaDivisi']) ?>
                    </td>

                    <td class="text-center">
                        <a href="dashboard.php?page=divisi_update&id_divisi=<?= $row['id_divisi'] ?>"
                           class="btn btn-outline-primary btn-sm rounded-3 me-1">
                            <i class="fa fa-edit"></i>
                        </a>

                        <a href="dashboard.php?page=divisi_delete&id_divisi=<?= $row['id_divisi'] ?>"
                           class="btn btn-outline-danger btn-sm rounded-3"
                           onclick="return confirm('Hapus divisi ini?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>

            <?php
                endwhile;
            else:
            ?>

            <tr>
                <td colspan="3" class="text-center text-muted py-4">
                    Belum ada data divisi.
                </td>
            </tr>

            <?php endif; ?>

            </tbody>

        </table>
    </div>
</div>