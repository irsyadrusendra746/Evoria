<?php
include '../../Config/koneksi.php';

if (isset($_POST['simpan'])) {

    $id_divisi  = $_POST['id_divisi'];
    $namaDivisi = $_POST['namaDivisi'];
    $deskripsi  = $_POST['deskripsi'];

    $cek = mysqli_query($conn, "
        SELECT * FROM divisipanitia
        WHERE id_divisi='$id_divisi'
    ");

    if(mysqli_num_rows($cek) > 0){
        echo "<script>
                alert('ID Divisi sudah terdaftar!');
                window.location='dashboard.php?page=divisi_create';
              </script>";
        exit();
    }

    $query = mysqli_query($conn, "
        INSERT INTO divisipanitia
        (id_divisi, namaDivisi, deskripsi)
        VALUES
        ('$id_divisi', '$namaDivisi', '$deskripsi')
    ");

    if($query){
        echo "<script>
                alert('Data berhasil ditambahkan!');
                window.location='dashboard.php?page=divisipanitia';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Gagal menambahkan data!');
              </script>";
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold" style="color:#2d1b4e;">
            Tambah Divisi Panitia
        </h2>
        <p class="text-secondary small">
            Tambahkan divisi panitia baru
        </p>
    </div>

    <a href="dashboard.php?page=divisipanitia"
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

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            ID Divisi
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="id_divisi"
                               class="form-control"
                               placeholder="Contoh: 1"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Nama Divisi
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="namaDivisi"
                               class="form-control"
                               placeholder="Contoh: Acara"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Deskripsi
                        </label>

                        <textarea
                            name="deskripsi"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan deskripsi divisi"></textarea>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="dashboard.php?page=divisipanitia"
                           class="btn btn-light border rounded-pill px-4">
                            Batal
                        </a>

                        <button type="submit"
                                name="simpan"
                                class="btn btn-purple rounded-pill px-5">
                            <i class="fa fa-save me-2"></i>
                            Simpan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>