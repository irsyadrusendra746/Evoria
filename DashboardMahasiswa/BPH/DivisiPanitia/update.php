<?php
include '../../Config/koneksi.php';

if(isset($_POST['update'])){

    $id_divisi  = $_POST['id_divisi'];
    $namaDivisi = $_POST['namaDivisi'];
    $deskripsi  = $_POST['deskripsi'];

    $query = mysqli_query($conn,"
        UPDATE divisipanitia
        SET
            namaDivisi = '$namaDivisi',
            deskripsi = '$deskripsi'
        WHERE id_divisi = '$id_divisi'
    ");

    if($query){
        echo "<script>
                alert('Data berhasil diperbarui!');
                window.location='dashboard.php?page=divisipanitia';
              </script>";
        exit();
    }else{
        echo "<script>
                alert('Gagal memperbarui data!');
              </script>";
    }
}

if(!isset($_GET['id_divisi'])){
    header("Location: dashboard.php?page=divisipanitia");
    exit();
}

$id_divisi = $_GET['id_divisi'];

$query = mysqli_query($conn,"
    SELECT *
    FROM divisipanitia
    WHERE id_divisi='$id_divisi'
");

if(mysqli_num_rows($query) == 0){
    echo "<script>
            alert('Data tidak ditemukan!');
            window.location='dashboard.php?page=divisi';
          </script>";
    exit();
}

$data = mysqli_fetch_assoc($query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold" style="color:#2d1b4e;">
            Edit Divisi Panitia
        </h2>
        <p class="text-secondary small">
            Perbarui data divisi panitia
        </p>
    </div>

    <a href="dashboard.php?page=divisi"
       class="btn btn-secondary btn-sm">
        <i class="fa fa-arrow-left me-1"></i>
        Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">

                <form method="POST">

                    <input type="hidden"
                           name="id_divisi"
                           value="<?= $data['id_divisi']; ?>">

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            ID Divisi
                        </label>

                        <input type="number"
                               class="form-control"
                               value="<?= $data['id_divisi']; ?>"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Nama Divisi
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="namaDivisi"
                               class="form-control"
                               value="<?= htmlspecialchars($data['namaDivisi']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Deskripsi
                        </label>

                        <textarea
                            name="deskripsi"
                            class="form-control"
                            rows="4"><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="dashboard.php?page=divisipanitia"
                           class="btn btn-light border rounded-pill px-4">
                            Batal
                        </a>

                        <button type="submit"
                                name="update"
                                class="btn btn-purple rounded-pill px-5">
                            <i class="fa fa-save me-2"></i>
                            Update
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>