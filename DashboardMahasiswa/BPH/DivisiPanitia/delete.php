<?php
include '../../Config/koneksi.php';

if(isset($_GET['id_divisi'])){

    $id_divisi = $_GET['id_divisi'];

    mysqli_query($conn,"
        DELETE FROM divisipanitia
        WHERE id_divisi='$id_divisi'
    ");

    echo "<script>
            alert('Data berhasil dihapus!');
            window.location='dashboard.php?page=divisipanitia';
          </script>";
}
?>