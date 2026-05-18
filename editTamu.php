<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Query buat ambil data tamu yang mau diedit
$sql = "SELECT * FROM tamu WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D3IF-49-03 607062530008 ALDO JAYA PRATAMA</title> <style>
        body { font-family: sans-serif; padding: 20px; }
        input[type="text"] { margin-bottom: 10px; padding: 5px; width: 250px; }
        a { text-decoration: none; color: purple; margin-left: 10px; }
    </style>
</head>
<body>

    <h2>Edit Data Tamu</h2>
    
    <form action="prosesedittamu.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" value="<?php echo $row['nama']; ?>" required><br>
        
        <label>No KTP</label><br>
        <input type="text" name="no_ktp" value="<?php echo $row['no_ktp']; ?>" required><br>
        
        <label>No HP</label><br>
        <input type="text" name="no_hp" value="<?php echo $row['no_hp']; ?>" required><br>
        
        <label>Alamat</label><br>
        <input type="text" name="alamat" value="<?php echo $row['alamat']; ?>" required><br><br>
        
        <button type="submit" name="update">Update Tamu</button>
        <a href="tamu.php">Batal</a>
    </form>

</body>
</html>