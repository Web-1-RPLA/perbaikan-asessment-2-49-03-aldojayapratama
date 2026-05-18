<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>D3IF-49-03 607062530008 ALDO</title> <style>
        body { font-family: serif; padding: 20px; } /* Pakai serif biar mirip gambar */
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #eee; padding: 8px; text-align: left; }
        th { background-color: #fafafa; border-bottom: 2px solid #ddd; }
        a { text-decoration: none; color: blue; }
    </style>
</head>
<body>

    <h2>Data Tamu</h2>
    <a href="index.php">Home</a> <a href="tambahTamu.php">Tambah Tamu</a>
    <hr style="border: 0; border-top: 1px solid #ddd;">

    <?php
    $sql = "SELECT * FROM tamu";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>No KTP</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['nama'] . "</td>
                    <td>" . $row['no_ktp'] . "</td>
                    <td>" . $row['no_hp'] . "</td>
                    <td>" . $row['alamat'] . "</td>
                    <td>
                        <a href='edittamu.php?id=" . $row['id'] . "'>Edit</a> 
                        <a href='hapustamu.php?id=" . $row['id'] . "' onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Belum ada data tamu.</p>";
    }
    ?>

</body>
</html>