<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>D3IF-49-03 607062530008 ALDO JAYA PRATAMA</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f9f9f9; }
        a { text-decoration: none; color: #3333cc; }
    </style>
</head>
<body>

    <h2>Data Kamar</h2>
    <a href="index.php">Home</a> <a href="tambahkamar.php">Tambah Kamar</a>
    <hr style="border: 0; border-top: 1px solid #ccc; margin-bottom: 20px;">

    <?php
    $sql = "SELECT * FROM kamar";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Nomor Kamar</th>
                    <th>Tipe</th>
                    <th>Harga/Malam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>";
        while($row = mysqli_fetch_assoc($result)) {
            $harga = "Rp " . number_format($row['harga_per_malam'], 0, ',', ',');
            
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['nomor_kamar'] . "</td>
                    <td>" . $row['tipe_kamar'] . "</td> 
                    <td>" . $harga . "</td>
                    <td>" . $row['status'] . "</td>
                    <td>
                        <a href='editkamar.php?id=" . $row['id'] . "'>Edit</a> 
                        <a href='hapuskamar.php?id=" . $row['id'] . "' onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Belum ada data kamar.</p>";
    }
    ?>

</body>
</html>