<?php
include 'koneksi.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $no_ktp = $_POST['no_ktp'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    $sql = "UPDATE tamu SET nama='$nama', no_ktp='$no_ktp', no_hp='$no_hp', alamat='$alamat' WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: tamu.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
}
?>