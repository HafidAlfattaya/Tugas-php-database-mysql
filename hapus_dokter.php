<?php
include("koneksi.php");

// cek apakah id ada
if (isset($_GET['id'])) {

    $id_dokter = $_GET['id'];

    // query hapus
    $query = "DELETE FROM dokter WHERE id_dokter='$id_dokter'";

    $result = mysqli_query($connect, $query);

    if ($result) {
        header("Location: manage_dokter.php");
        exit();
    } else {
        echo "Gagal menghapus data: " . mysqli_error($connect);
    }

} else {
    echo "ID dokter tidak ditemukan";
}
?>