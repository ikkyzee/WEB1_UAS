<?php
?>

<nav class="navbar navbar-expand-lg landing-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
            <i class="fas fa-layer-group me-2"></i>Karunia Textile
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="#products">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                <li class="nav-item ms-lg-3">
                    <a href="index.php?page=login" class="btn btn-primary px-4 rounded-pill">Masuk</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="landing-hero d-flex align-items-center text-center">
    <div class="container hero-content animate-fade-up">
        <h1>Supplier Bahan Kaos <br>Terlengkap & Berkualitas</h1>
        <p class="lead mb-4">Menyediakan berbagai macam bahan kaos, jaket, dan jersey dengan kualitas premium. Ready
            stock dan siap kirim ke seluruh Indonesia.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="#products" class="btn btn-primary btn-lg rounded-pill px-5">Lihat Produk</a>
            <a href="https://wa.me/628112282255" class="btn btn-outline-light btn-lg rounded-pill px-5">Hubungi
                Kami</a>
        </div>
    </div>
</header>

<section id="about" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5 animate-fade-up">
            <h2 class="fw-bold fs-1">Kenapa Karunia Textile?</h2>
            <p class="text-muted">Komitmen kami untuk memberikan yang terbaik bagi bisnis tekstil anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 animate-fade-up delay-100">
                <div class="feature-card text-center">
                    <div class="feature-icon"><i class="fas fa-boxes"></i></div>
                    <h4>Ready Stock</h4>
                    <p class="text-muted">Stok melimpah dengan ribuan pilihan warna siap kirim kapanpun anda
                        butuhkan.</p>
                </div>
            </div>
            <div class="col-md-4 animate-fade-up delay-200">
                <div class="feature-card text-center">
                    <div class="feature-icon"><i class="fas fa-medal"></i></div>
                    <h4>Kualitas Juara</h4>
                    <p class="text-muted">Standard kualitas premium OEKO-TEX yang aman dan nyaman untuk segala
                        kebutuhan.</p>
                </div>
            </div>
            <div class="col-md-4 animate-fade-up delay-300">
                <div class="feature-card text-center">
                    <div class="feature-icon"><i class="fas fa-shipping-fast"></i></div>
                    <h4>Kirim Seluruh Indonesia</h4>
                    <p class="text-muted">Bekerjasama dengan berbagai ekspedisi terpercaya untuk menjangkau lokasi
                        anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="products" class="py-5">
    <div class="container py-5">
        <div class="text-center mb-5 animate-fade-up">
            <h2 class="fw-bold fs-1">Produk Unggulan</h2>
            <p class="text-muted">Pilihan bahan terbaik untuk kebutuhan konveksi anda</p>
        </div>
        <div class="row g-4">
            <?php
            $products = [
                ['Cotton Combed 30s', 'Bahan standar kaos distro yang adem dan menyerap keringat.', 'https://images.unsplash.com/photo-1620799140408-ed5341cd2431?q=80&w=1000&auto=format&fit=crop'],
                ['Cotton Bamboo', 'Anti bakteri, lebih halus dan ramah lingkungan.', 'https://images.unsplash.com/photo-1613909207039-6b173b755cc1?q=80&w=1000&auto=format&fit=crop'],
                ['Pique Hexagon', 'Khas polo shirt dengan tekstur segi enam yang elegan.', 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=1000&auto=format&fit=crop'],
                ['Fleece Premium', 'Bahan jaket dan hoodie yang tebal dan hangat.', 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?q=80&w=1000&auto=format&fit=crop'],
                ['Baby Terry', 'Lembut di kulit, cocok untuk sweater dan pakaian anak.', 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?q=80&w=1000&auto=format&fit=crop'],
                ['Dryfit Jersey', 'Cepat kering dan ringan, solusi terbaik untuk olahraga.', 'https://images.unsplash.com/photo-1517686469429-8bdb88b9f907?q=80&w=1000&auto=format&fit=crop']
            ];

            foreach ($products as $index => $product):
                ?>
                <div class="col-md-4 col-lg-4 animate-fade-up delay-<?= ($index % 3) * 100 ?>">
                    <div class="card product-card h-100">
                        <img src="<?= $product[2] ?>" class="product-img" alt="<?= $product[0] ?>">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                <?= $product[0] ?>
                            </h5>
                            <p class="card-text small text-muted">
                                <?= $product[1] ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="#" class="btn btn-outline-primary rounded-pill px-4">Lihat Katalog Lengkap</a>
        </div>
    </div>
</section>

<footer id="contact" class="landing-footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-4">
                <h5 class="text-white mb-4">Karunia Textile</h5>
                <p class="small">Partner terbaik untuk kebutuhan bahan kain anda. Menyediakan kualitas terbaik
                    dengan harga bersaing sejak 2010.</p>
                <div class="mt-4">
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <h5 class="text-white mb-4">Lokasi Kami</h5>
                <ul class="list-unstyled small">
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Jl. Otto Iskandardinata
                        143A, Bandung</li>
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Jl. Batununggal Indah
                        Raya 165, Bandung</li>
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2 text-primary"></i> Jl. Kapasan No. 33,
                        Surabaya</li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5 class="text-white mb-4">Jam Operasional</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2 d-flex justify-content-between"><span>Senin - Jumat</span> <span>08:00 -
                            16:30</span></li>
                    <li class="mb-2 d-flex justify-content-between"><span>Sabtu</span> <span>08:00 - 14:00</span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between text-danger"><span>Minggu</span>
                        <span>Tutup</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-top border-secondary mt-5 pt-4 text-center small">
            <p class="mb-0">&copy; 2024 PT Karunia Textile Indonesia. All rights reserved.</p>
        </div>
    </div>
</footer>