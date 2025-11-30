<?php
// Detail Koneksi (Harus Sesuai dengan setting XAMPP/MAMP Anda)
$host = "localhost"; 
$user = "root";      
$pass = "";          // KOSONG jika menggunakan XAMPP/WAMP default
$db = "wisata";      // Pastikan database bernama 'wisata' sudah ada di phpMyAdmin

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    // Berhenti total jika koneksi gagal
    die("Koneksi gagal: " . $conn->connect_error);
}
// Koneksi berhasil
?>