<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Maroon Sports | Katalog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-maroon { background-color: #800000; }
        .text-maroon { color: #800000; }
        /* CSS EFEK TIMBUL */
        .card-timbul { 
            transition: all 0.3s ease-in-out; 
            border: none; 
        }
        .card-timbul:hover { 
            transform: translateY(-10px); 
            box-shadow: 0 15px 30px rgba(0,0,0,0.2) !important; 
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    
    <div class="bg-maroon text-white py-5 mb-5 shadow-sm">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">PROMO SMASH GEDE! 🎾</h1>
            <p class="lead">Dapatkan perlengkapan Tenis & Padel kualitas premium dengan diskon hingga 30%.</p>
        </div>
    </div>

    <div class="container mt-5" id="produk">
        <h2 class="fw-bold mb-4">Katalog Produk</h2>
        <div class="row">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM products");
            // Memulai perulangan
            while($p = mysqli_fetch_assoc($query)): 
            ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 card-timbul rounded-4 overflow-hidden shadow-sm">
                    <img src="img/<?= $p['image'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <span class="badge bg-maroon mb-2 rounded-pill px-3"><?= $p['category'] ?></span>
                        <h5 class="card-title fw-bold"><?= $p['name'] ?></h5>
                        <p class="card-text text-muted small"><?= $p['description'] ?></p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="text-maroon fw-bold mb-0">Rp <?= number_format($p['price']) ?></h5>
                            <button class="btn btn-dark btn-sm rounded-circle">+</button>
                        </div>
                    </div>
                </div>
            </div>     
            <?php endwhile; ?>
        </div>
    </div>
     <?php include 'footer.php'; ?>
</body>
</html>