<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>D3IF-49-03 607062530008 ALDO JAYA PRATAMA</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; padding: 20px; }
        h2 { margin-bottom: 15px; }
        select, input[type="date"] { width: 200px; margin-bottom: 10px; display: block; padding: 2px; }
        label { display: block; margin-bottom: 2px; font-size: 16px; }
        button { margin-top: 5px; }
        a.batal { text-decoration: underline; color: #551A8B; margin-left: 5px; font-size: 16px; }
    </style>
</head>
<body>

    <h2>Tambah Reservasi Baru</h2>
    
    <form action="prosesreservasi.php" method="POST">
        
        <label>Tamu</label>
        <select name="id_tamu" required>
            <option value="">Pilih Tamu</option>
            <?php
            $sqlTamu = "SELECT * FROM tamu";
            $resTamu = mysqli_query($conn, $sqlTamu);
            if(mysqli_num_rows($resTamu) > 0){
                while($row = mysqli_fetch_assoc($resTamu)){
                    echo "<option value='".$row['id']."'>".$row['nama']." (".$row['no_ktp'].")</option>";
                }
            } else {
                echo "<option value=''>Tidak ada Tamu</option>";
            }
            ?>
        </select>

        <label>Kamar</label>
        <select name="id_kamar" required>
            <option value="">Pilih Kamar</option>
            <?php
            $sqlKamar = "SELECT * FROM kamar WHERE status='Tersedia'";
            $resKamar = mysqli_query($conn, $sqlKamar);
            if(mysqli_num_rows($resKamar) > 0){
                while($row = mysqli_fetch_assoc($resKamar)){
                    echo "<option value='".$row['id']."'>Kamar ".$row['nomor_kamar']." - ".$row['tipe_kamar']."</option>";
                }
            } else {
                echo "<option value=''>Kosong</option>";
            }
            ?>
        </select>

        <label>Tanggal Check-in</label>
        <input type="date" name="check_in" required>

        <label>Tanggal Check-out</label>
        <input type="date" name="check_out" required>
        
        <button type="submit" name="submit">Simpan Reservasi</button>
        <a href="reservasi.php" class="batal">Batal</a>
    </form>

</body>
</html>