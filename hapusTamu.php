<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "DELETE FROM tamu WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: tamu.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>