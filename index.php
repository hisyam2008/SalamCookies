<?php
// Nomor WhatsApp (gunakan format internasional tanpa + dan -)
$whatsapp_number = '6281320991154';

$products = [
    ['name' => 'Roti Tawar Premium', 'price' => 'Rp 15.000', 'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400', 'desc' => 'Roti tawar lembut dan segar'],
    ['name' => 'Croissant Butter', 'price' => 'Rp 12.000', 'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400', 'desc' => 'Croissant renyah dengan butter asli'],
    ['name' => 'Kue Brownies', 'price' => 'Rp 25.000', 'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=400', 'desc' => 'Brownies coklat premium'],
    ['name' => 'Kue Lapis Legit', 'price' => 'Rp 85.000', 'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400', 'desc' => 'Lapis legit tradisional'],
    ['name' => 'Donat Aneka Rasa', 'price' => 'Rp 8.000', 'image' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400', 'desc' => 'Donat lembut dengan topping menarik'],
    ['name' => 'Kue Nastar', 'price' => 'Rp 45.000', 'image' => 'https://images.unsplash.com/photo-1599785209796-786432b228bc?w=400', 'desc' => 'Nastar selai nanas premium']
];

$testimonials = [
    ['name' => 'Ibu Sarah', 'text' => 'Roti dan kuenya selalu fresh dan enak! Favorit keluarga saya.', 'rating' => 5],
    ['name' => 'Bapak Andi', 'text' => 'Pelayanan cepat dan produk berkualitas. Sangat recommended!', 'rating' => 5],
    ['name' => 'Siti Nurhaliza', 'text' => 'Harga terjangkau dengan rasa yang luar biasa. Pasti langganan!', 'rating' => 5]
];

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $msg = htmlspecialchars($_POST['message'] ?? '');
    
    if ($name && $email && $msg) {
        $message = '<div class="alert success">Terima kasih! Pesan Anda telah dikirim.</div>';
    } else {
        $message = '<div class="alert error">Mohon lengkapi semua field.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Roti & Kue Premium - Segar Setiap Hari</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="logo">
                    <i class="fas fa-bread-slice"></i>
                    <span>Roti & Kue Premium</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#products">Produk</a></li>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#testimonials">Testimoni</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
                <div class="nav-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Roti & Kue Segar Setiap Hari</h1>
            <p class="hero-subtitle">Dibuat dengan bahan premium dan cinta untuk keluarga Indonesia</p>
            <div class="hero-buttons">
                <a href="#products" class="btn btn-primary">Lihat Produk</a>
                <a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo,%20saya%20ingin%20bertanya%20tentang%20produk%20Anda" target="_blank" class="btn btn-secondary"><i class="fab fa-whatsapp"></i> Chat WhatsApp</a>
            </div>
        </div>
        <div class="hero-features">
            <div class="feature-box">
                <i class="fas fa-check-circle"></i>
                <span>100% Fresh</span>
            </div>
            <div class="feature-box">
                <i class="fas fa-award"></i>
                <span>Kualitas Premium</span>
            </div>
            <div class="feature-box">
                <i class="fas fa-truck"></i>
                <span>Delivery Cepat</span>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <h2 class="section-title">Produk Kami</h2>
            <p class="section-subtitle">Pilihan roti dan kue terbaik untuk Anda</p>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                        <div class="product-overlay">
                            <a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo,%20saya%20ingin%20memesan%20*<?= urlencode($product['name']) ?>*%20dengan%20harga%20<?= urlencode($product['price']) ?>" target="_blank" class="btn-order">Pesan Sekarang</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3><?= $product['name'] ?></h3>
                        <p><?= $product['desc'] ?></p>
                        <div class="product-footer">
                            <span class="price"><?= $product['price'] ?></span>
                            <a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo,%20saya%20ingin%20memesan%20*<?= urlencode($product['name']) ?>*%20dengan%20harga%20<?= urlencode($product['price']) ?>" target="_blank" class="btn-cart"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1517433670267-08bbd4be890f?w=600" alt="Bakery">
                </div>
                <div class="about-text">
                    <h2>Tentang Kami</h2>
                    <p>Kami adalah toko roti dan kue yang telah berpengalaman lebih dari 10 tahun dalam menyajikan produk berkualitas tinggi. Setiap produk dibuat dengan bahan pilihan dan proses yang higienis.</p>
                    <div class="about-stats">
                        <div class="stat-item">
                            <h3>10+</h3>
                            <p>Tahun Pengalaman</p>
                        </div>
                        <div class="stat-item">
                            <h3>50+</h3>
                            <p>Varian Produk</p>
                        </div>
                        <div class="stat-item">
                            <h3>1000+</h3>
                            <p>Pelanggan Setia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2 class="section-title">Testimoni Pelanggan</h2>
            <p class="section-subtitle">Apa kata mereka tentang produk kami</p>
            <div class="testimonials-grid">
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <div class="stars">
                        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?= $testimonial['text'] ?>"</p>
                    <p class="testimonial-author">- <?= $testimonial['name'] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Hubungi Kami</h2>
            <p class="section-subtitle">Ada pertanyaan? Kami siap membantu Anda</p>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p>Jl. Bumi Pesona Asri Blok B1 No.101</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <h4>WhatsApp</h4>
                            <p><a href="https://wa.me/<?= $whatsapp_number ?>" target="_blank" style="color: #7f8c8d; text-decoration: none;">+62 813-2099-1154</a></p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>SalamCookies@gmail.com</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Jam Buka</h4>
                            <p>Senin - Minggu: 07:00 - 21:00</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <?= $message ?>
                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Nama Anda" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Email Anda" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" rows="5" placeholder="Pesan Anda" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><i class="fas fa-bread-slice"></i> Roti & Kue Premium</h3>
                    <p>Menyajikan roti dan kue berkualitas tinggi untuk keluarga Indonesia sejak 2014.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/<?= $whatsapp_number ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Link Cepat</h4>
                    <ul>
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#products">Produk</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kategori Produk</h4>
                    <ul>
                        <li><a href="#">Roti</a></li>
                        <li><a href="#">Kue Kering</a></li>
                        <li><a href="#">Kue Basah</a></li>
                        <li><a href="#">Pastry</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Newsletter</h4>
                    <p>Dapatkan promo dan update terbaru</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Email Anda">
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Roti & Kue Premium. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/<?= $whatsapp_number ?>?text=Halo,%20saya%20ingin%20bertanya%20tentang%20produk%20Anda" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('active');
        });

        document.querySelectorAll('.nav-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.querySelector('.nav-menu').classList.remove('active');
            });
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
