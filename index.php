<?php
require_once 'config/koneksi.php';

// Ambil data produk
$produk = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
$galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Kalisa Aluminium - Spesialis Aluminium & Kaca</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/desain/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="#home">KALISA ALUMUNIUM</a>
            </div>
            <div class="nav-menu" id="nav-menu">
                <a href="#home" class="nav-link">Home</a>
                <a href="#tentang" class="nav-link">Tentang</a>
                <a href="#produk" class="nav-link">Produk</a>
                <a href="#galeri" class="nav-link">Galeri</a>
                <a href="#kontak" class="nav-link">Kontak</a>
            </div>
            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/6281234567890?text=Halo%20Aluminium%20Jaya%20-%20Saya%20ingin%20bertanya" 
       class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Section Home (Hero) -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Spesialis Aluminium & Kaca Berkualitas</h1>
            <p class="hero-subtitle">Pengerjaan profesional dengan harga terjangkau dan garansi panjang</p>
            <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20aluminium" 
               class="btn-primary" target="_blank">Hubungi WhatsApp</a>
        </div>
    </section>

    <!-- Section Keunggulan -->
    <section id="keunggulan" class="keunggulan">
        <div class="container">
            <h2 class="section-title">Keunggulan Kami</h2>
            <div class="keunggulan-grid">
                <div class="keunggulan-item">
                    <i class="fas fa-tags"></i>
                    <h3>Harga Terjangkau</h3>
                    <p>Kualitas premium dengan harga kompetitif</p>
                </div>
                <div class="keunggulan-item">
                    <i class="fas fa-certificate"></i>
                    <h3>Bahan Berkualitas</h3>
                    <p>Aluminium grade A + kaca tempered</p>
                </div>
                <div class="keunggulan-item">
                    <i class="fas fa-clock"></i>
                    <h3>Pengerjaan Cepat</h3>
                    <p>Proyek selesai tepat waktu</p>
                </div>
                <div class="keunggulan-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Bergaransi</h3>
                    <p>Garansi hingga 5 tahun</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Tentang -->
    <section id="tentang" class="tentang">
        <div class="container">
            <h2 class="section-title">Tentang Kami</h2>
            <div class="tentang-content">
                <div class="tentang-text">
                    <h3>Kalisa Alumunium</h3>
                    <p>Didirikan sejak 2018, Spesialisasi utama kami adalah pembuatan kusen aluminium, pintu, jendela, partisi kaca, dan kanopi dengan desain modern.</p>
                    <div class="stats">
                        <div class="stat">
                            <h4>8+</h4>
                            <p>Tahun Pengalaman</p>
                        </div>
                        <div class="stat">
                            <h4>1000+</h4>
                            <p>Proyek Selesai</p>
                        </div>
                        <div class="stat">
                            <h4>100%</h4>
                            <p>Kepuasan Pelanggan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Produk -->
    <section id="produk" class="produk">
        <div class="container">
            <h2 class="section-title">Katalog Produk</h2>
            <div class="produk-grid" id="produk-grid">
                <?php while($p = mysqli_fetch_assoc($produk)): ?>
                <div class="produk-card">
                    <div class="produk-image">
                        <img src="uploads/<?php echo $p['gambar']; ?>" alt="<?php echo $p['nama_produk']; ?>" 
                             onerror="this.src='assets/images/no-image.png'">
                    </div>
                    <div class="produk-info">
                        <h3><?php echo $p['nama_produk']; ?></h3>
                        <p><?php echo substr($p['deskripsi'], 0, 100); ?>...</p>
                        <div class="produk-price">Rp <?php echo number_format($p['harga'], 0, ',', '.'); ?></div>
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20ingin%20pesan%20<?php echo urlencode($p['nama_produk']); ?>" 
                           class="btn-whatsapp" target="_blank">
                            <i class="fab fa-whatsapp"></i> Pesan via WA
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Section Galeri -->
    <section id="galeri" class="galeri">
        <div class="container">
            <h2 class="section-title">Galeri Proyek</h2>
            <div class="galeri-grid">
                <?php while($g = mysqli_fetch_assoc($galeri)): ?>
                <div class="galeri-item">
                    <img src="uploads/<?php echo $g['gambar']; ?>" alt="Galeri" 
                         onerror="this.src='assets/images/no-image.png'">
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- Section Kontak -->
    <section id="kontak" class="kontak">
        <div class="container">
            <h2 class="section-title">Hubungi Kami</h2>
            <div class="kontak-content">
                <div class="kontak-info">
                    <div class="kontak-item">
                        <i class="fas fa-whatsapp"></i>
                        <div>
                            <h4>WhatsApp</h4>
                            <a href="https://wa.me/6281234567890" target="_blank">0812-3456-7890</a>
                        </div>
                    </div>
                    <div class="kontak-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p>Dauh Puri Klod, Denpasar Barat, Denpasar City, Bali 80225</p>
                        </div>
                    </div>
                    <div class="kontak-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Jam Operasional</h4>
                            <p>Senin - Sabtu: 08.00 - 17.00</p>
                        </div>
                    </div>
                </div>
                <div class="kontak-form">
                    <form id="kontakForm">
                        <input type="text" placeholder="Nama Lengkap" required>
                        <input type="tel" placeholder="No. WhatsApp" required>
                        <textarea placeholder="Pesan Anda..." rows="5" required></textarea>
                        <button type="submit" class="btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Toko Kalisa Alumunium. All rights reserved.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-whatsapp"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
            </div>
        </div>
    </footer>

    <script src="assets/interaktif/script.js"></script>
</body>
</html>