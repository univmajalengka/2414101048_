<?php
// Tiga baris ini untuk menampilkan error jika koneksi gagal
ini_set('display_errors', 1);
error_reporting(E_ALL);
// Batas akhir tambahan

// Memanggil file koneksi database
require_once 'koneksi.php';

// 1. Cek apakah ID dikirimkan melalui URL (dari link Hapus di admin_data.php)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // Ambil ID dari URL dan pastikan itu adalah integer
    $id_hapus = (int)$_GET['id'];
    
    // 2. Siapkan Query DELETE yang aman (menggunakan Prepared Statement)
    $sql = "DELETE FROM pemesanan WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        // Jika gagal menyiapkan statement
        die("Error Prepare SQL: " . $conn->error);
    }
    
    // Bind parameter (mengikat nilai ID ke query, "i" berarti integer)
    $stmt->bind_param("i", $id_hapus);
    
    // 3. Eksekusi perintah DELETE
    if ($stmt->execute()) {
        // Sukses: redirect kembali ke halaman admin agar tabel ter-refresh
        header("Location: admin_data.php");
        exit();
    } else {
        // Gagal eksekusi
        echo "Error menghapus data: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    // Jika ID tidak ditemukan (pengguna mengakses file ini tanpa mengklik tombol)
    header("Location: admin_data.php");
    exit();
}
?>