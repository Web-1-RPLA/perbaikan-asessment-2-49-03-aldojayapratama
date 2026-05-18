<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>D3IF-49-03 607062530008 ALDO JAYA PRATAMA</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; padding: 20px; }
        input[type="text"], input[type="number"], select { width: 200px; margin-bottom: 10px; display: block; }
        label { display: block; margin-bottom: 3px; font-size: 18px; }
    </style>
</head>
<body>

    <h2>Tambah Kamar Baru</h2>
    
    <form action="proseskamar.php" method="POST">
        <label>Nomor Kamar</label>
        <input type="text" name="nomor_kamar" required>
        
        <label>Tipe Kamar</label>
        <select name="tipe_kamar" required>
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Suite">Suite</option>
        </select>
        
        <label>Harga per Malam</label>
        <input type="number" name="harga_per_malam" required>
        
        <button type="submit" name="submit">Simpan Kamar</button>
        <a href="kamar.php" style="text-decoration: none; color: #3333cc; margin-left: 5px;">Batal</a>
    </form>

</body>
</html>