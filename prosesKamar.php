<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nomor_kamar = $_POST['nomor_kamar'];
    $tipe_kamar = $_POST['tipe_kamar'];
    $harga_per_malam = $_POST['harga_per_malam'];
    
    $status = 'Tersedia';

    $sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam, status) VALUES ('$nomor_kamar', '$tipe_kamar', '$harga_per_malam', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: kamar.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>