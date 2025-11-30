<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'koneksi.php'; 

$sql = "SELECT id, nama_lengkap, email_pemesan, wisata_pilihan, booking_mode, jumlah_peserta, tanggal_berangkat, tanggal_pemesanan FROM pemesanan ORDER BY tanggal_pemesanan DESC";

$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pemesanan Admin</title>
    <link rel="stylesheet" href="style.css">
    <style> 
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 0.9em; } 
        .data-table th, .data-table td { border: 1px solid #ddd; padding: 10px 8px; text-align: left; } 
        .data-table th { background-color: #00796b; color: white; text-align: center; } 
        .data-table tr:nth-child(even) { background-color: #f2f2f2; }
        .back-link { display: block; margin: 20px 0; padding: 10px 0; color: #00796b; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <main class="container">
        <a href="index.html" class="back-link">← Kembali ke Beranda</a>

        <h1>📋 Data Pemesanan Tiket Wisata</h1>
        <p>Total pemesanan: **<?php echo $result->num_rows; ?>**</p>

        <?php 
        // BLOCK PHP YANG MENCETAK TABEL
        if ($result->num_rows > 0) {
            echo "<table class='data-table'>";
            echo "<thead><tr><th>ID</th><th>Nama Lengkap</th><th>Email</th><th>Wisata</th><th>Mode</th><th>Jumlah</th><th>Tgl Berangkat</th><th>Tgl Pesan</th><th>Aksi</th></tr></thead>";
            echo "<tbody>";

            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["nama_lengkap"] . "</td>";
                echo "<td>" . $row["email_pemesan"] . "</td>";
                echo "<td>" . $row["wisata_pilihan"] . "</td>";
                echo "<td>" . $row["booking_mode"] . "</td>";
                echo "<td style='text-align: center;'>" . $row["jumlah_peserta"] . "</td>";
                echo "<td>" . date("d M Y", strtotime($row["tanggal_berangkat"])) . "</td>";
                echo "<td>" . date("d M Y H:i", strtotime($row["tanggal_pemesanan"])) . "</td>";
                // KOLOM AKSI (TOMBOL HAPUS)
            echo "<td style='text-align: center;'>";
            echo "<a href='delete_data.php?id=" . $row["id"] . "' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data pemesanan ID " . $row["id"] . "?')\" class='delete-link'>❌ Hapus</a>";
            echo "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p style='text-align: center; color: red;'>Belum ada data pemesanan yang masuk.</p>";
        }

        $conn->close();
        ?>
    </main>
</body>
</html>