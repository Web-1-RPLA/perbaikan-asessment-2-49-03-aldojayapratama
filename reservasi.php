<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>D3IF-49-03 607062530008 ALDO</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; padding: 20px; }
        h2 { margin-bottom: 15px; }
        a { text-decoration: underline; color: #551A8B; margin-right: 5px; font-size: 16px; }
        hr { border: 0; border-top: 1px solid #ccc; margin-top: 10px; margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        th { font-weight: bold; }
    </style>
</head>
<body>

    <h2>Data Reservasi</h2>
    <a href="index.php">Home</a> <a href="tambahreservasi.php">Tambah Reservasi</a>
    <hr>

    <?php
    $sql = "SELECT reservasi.id, tamu.nama, kamar.nomor_kamar, kamar.tipe_kamar, reservasi.tanggal_checkin, reservasi.tanggal_checkout, reservasi.status 
            FROM reservasi 
            INNER JOIN tamu ON reservasi.id_tamu = tamu.id 
            INNER JOIN kamar ON reservasi.id_kamar = kamar.id";
            
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table>
                <tr>
                    <th>ID</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Tipe</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['nama'] . "</td>
                    <td>" . $row['nomor_kamar'] . "</td>
                    <td>" . $row['tipe_kamar'] . "</td>
                    <td>" . $row['tanggal_checkin'] . "</td>
                    <td>" . $row['tanggal_checkout'] . "</td>
                    <td>" . $row['status'] . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Belum ada data reservasi.</p>";
    }
    ?>

</body>
</html>