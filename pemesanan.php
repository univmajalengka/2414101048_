<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket Wisata</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <nav class="main-menu">
        <ul>
            <li><a href="index.html">BERANDA</a></li>
            
            <li><a href="about.html">ABOUT</a></li>
            <li class="dropdown">
                <a href="#">OBYEK WISATA</a>
                <div class="dropdown-content">
                    <a href="cikadongdong.html">Cikadongdong</a>  
                    <a href="curug_cipeteuy.html">Curug Cipeteuy</a> 
                </div>
            </li>
            <li><a href="fasilitas.html">FASILITAS WISATA</a></li>
            <li><a href="paket_wisata.html">PAKET WISATA</a></li>
            
       <li><a href="pemesanan.php">PEMESANAN</a></li>

            <li><a href="galeri.html">GALERI</a></li>
        </ul>
    </nav>

    <main class="container">
        <header class="content-header" style="margin-top: 50px;">
            <h1>Pemesanan Tiket Wisata</h1>
            <p>Pilih paket petualangan Anda dan isi formulir di bawah ini.</p>
        </header>

        <section id="form-section" style="margin: 40px 0;">
            
          <form action="process_pemesanan.php" method="POST" class="booking-form">
        
                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama_lengkap" required> 
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email_pemesan" required> 
                </div>

                <div class="form-group">
                    <label for="paket">Pilih Wisata:</label>
                    <select id="paket" name="wisata_pilihan" required> 
                        <option value="" disabled selected>-- Pilih Wisata --</option>
                        <option value="Cikadongdong River Tubing">Cikadongdong River Tubing</option>
                        <option value="Curug Cipeteuy">Curug Cipeteuy</option>
                        <option value="Telaga Biru Nila">Telaga Biru Nila</option>
                        <option value="Curug Ibun Pelangi">Curug Ibun Pelangi</option>
                        <option value="Curug Muara Jaya">Curug Muara Jaya</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Pilih Jenis Pemesanan:</label>
                    <div>
                        <input type="radio" id="mode-paket" name="booking_mode" value="paket" checked>
                        <label for="mode-paket">Paket Rombongan</label>
                    </div>
                    <div>
                        <input type="radio" id="mode-personal" name="booking_mode" value="personal">
                        <label for="mode-personal">Pemesanan Personal</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Peserta</label>
                    <input type="number" id="jumlah" name="jumlah_peserta" required min="1"> 
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Keberangkatan:</label>
                    <input type="date" id="tanggal" name="tanggal_berangkat" required>
                </div>
                <button type="submit" class="btn-submit">Pesan Sekarang</button>
            </form>
        </section>

    </main>

    <footer>
        <p>&copy; 2025 Wisata Majalengka. Semua Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>