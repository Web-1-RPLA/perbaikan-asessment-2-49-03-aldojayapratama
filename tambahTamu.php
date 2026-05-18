<!DOCTYPE html>
<html>
<head>
    <title>D3IF-49-03 607062530008 ALDO JAYA PRATAMA</title>
</head>
<body>
    <h2>Tambah Tamu Baru</h2>
    <form action="prosesTamu.php" method="POST">
        <label>Nama Lengkap</label><br>
        <input type="text" name="nama" required><br><br>
        
        <label>No KTP</label><br>
        <input type="text" name="no_ktp" required><br><br>
        
        <label>No HP</label><br>
        <input type="text" name="no_hp" required><br><br>
        
        <label>Alamat</label><br>
        <input type="text" name="alamat" required><br><br>
        
        <button type="submit" name="submit">Simpan Tamu</button>
        <a href="tamu.php">Batal</a>
    </form>
</body>
</html>