<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $no_ktp = $_POST['no_ktp'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$nama', '$no_ktp', '$no_hp', '$alamat')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: tamu.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>