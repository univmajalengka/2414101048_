<?php
// Panggil file koneksi
require_once 'koneksi.php'; 

// Cek apakah data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Ambil dan amankan (sanitasi) data dari formulir
    $nama = $conn->real_escape_string($_POST['nama_lengkap']);
    $email = $conn->real_escape_string($_POST['email_pemesan']);
    $wisata = $conn->real_escape_string($_POST['wisata_pilihan']);
    $mode = $conn->real_escape_string($_POST['booking_mode']);
    $jumlah = (int)$_POST['jumlah_peserta'];
    $tanggal_berangkat = $_POST['tanggal_berangkat'];
    
    // Query SQL menggunakan Prepared Statements (Paling Aman)
    $sql = "INSERT INTO pemesanan (nama_lengkap, email_pemesan, wisata_pilihan, booking_mode, jumlah_peserta, tanggal_berangkat, tanggal_pemesanan) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    
    // Cek jika prepared statement gagal
    if ($stmt === false) {
        die("Error Prepare SQL: " . $conn->error);
    }
    
    // Bind Parameter (s: string, i: integer) - Harus 6 parameter!
    $stmt->bind_param("ssssis", $nama, $email, $wisata, $mode, $jumlah, $tanggal_berangkat);
    
    // Eksekusi dan cek keberhasilan
    if ($stmt->execute()) {
        header("Location: konfirmasi.php?status=sukses");
        exit(); 
    } else {
        // Tampilkan error detail jika gagal
        echo "<h1>❌ Gagal Menyimpan Data. Error: " . $stmt->error . "</h1>";
    }

    $stmt->close();
    $conn->close();
    
} else {
    // Jika diakses tanpa submit form
    header("Location: pemesanan.php");
    exit();
}
?>