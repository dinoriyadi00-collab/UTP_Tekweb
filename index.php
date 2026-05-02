<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maroon Sports | Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('img/lapangan.jpg');
            background-size: cover;
            background-position: center;
            height: 90vh;
            display: flex;
            align-items: center;
            color: white;
        }
        .bg-maroon { background-color: #800000; }
        .btn-maroon { background-color: #800000; color: white; border: none; }
        .btn-maroon:hover { background-color: #600000; color: white; }
        .card {
    transition: transform 0.3s ease;
}
.card:hover {
    transform: scale(1.05);
}
    </style>
</head>
<body class="bg-light">
    
    <?php include 'navbar.php'; ?>

    <header class="hero-section">
        <div class="container text-center">
            <h1 class="display-2 fw-bold mb-3">SMASH THE LIMITS</h1>
            <p class="lead mb-5">Penyedia perlengkapan Padel kualitas premium pertama di Bogor. <br> Temukan raket dan aksesoris terbaik untuk performa maksimalmu.</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <a href="katalog.php" class="btn btn-warning btn-lg px-5 rounded-pill fw-bold shadow">Mulai Belanja</a>
                <a href="#about" class="btn btn-outline-light btn-lg px-5 rounded-pill">Tentang Kami</a>
            </div>
        </div>
    </header>

    <section id="about" class="py-5 bg-white">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-4 card border-0 shadow-sm h-100">
                        <h3 class="mb-3">🏸</h3>
                        <h5 class="fw-bold">Premium Rackets</h5>
                        <p class="text-muted small">Pilihan raket dari brand ternama seperti Babolat, Head, dan Bullpadel.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 card border-0 shadow-sm h-100">
                        <h3 class="mb-3">🚚</h3>
                        <h5 class="fw-bold">Fast Delivery</h5>
                        <p class="text-muted small">Pengiriman instan untuk area Bogor dan sekitarnya.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 card border-0 shadow-sm h-100">
                        <h3 class="mb-3">✅</h3>
                        <h5 class="fw-bold">100% Original</h5>
                        <p class="text-muted small">Jaminan barang asli atau uang kembali 100%.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-maroon text-white text-center">
        <div class="container">
            <h2 class="fw-bold">SPECIAL PROMO!</h2>
            <p>Dapatkan diskon 20% untuk pembelian raket pertama bagi mahasiswa.</p>
            <a href="katalog.php" class="btn btn-light mt-3 px-4 fw-bold">Cek Stok Sekarang</a>
        </div>
    </section>

    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>