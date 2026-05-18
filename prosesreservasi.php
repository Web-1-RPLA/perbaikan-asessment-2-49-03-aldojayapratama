<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $id_tamu = $_POST['id_tamu'];
    $id_kamar = $_POST['id_kamar'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    
    $status = 'Aktif';

    $sql = "INSERT INTO reservasi (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout, status) 
            VALUES ('$id_tamu', '$id_kamar', '$check_in', '$check_out', '$status')";
    
    if (mysqli_query($conn, $sql)) {
        mysqli_query($conn, "UPDATE kamar SET status='Terisi' WHERE id='$id_kamar'");
        header("Location: reservasi.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>