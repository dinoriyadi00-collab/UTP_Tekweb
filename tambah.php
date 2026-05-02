<?php 
include 'koneksi.php'; 
if(isset($_POST['simpan'])) {
    $n = $_POST['nama']; $k = $_POST['kat']; $h = $_POST['harga']; $i = $_POST['img']; $d = $_POST['desc'];
    mysqli_query($conn, "INSERT INTO products (name, category, price, image, description) VALUES ('$n', '$k', '$h', '$i', '$d')");
    header("Location: admin.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="card p-4 mx-auto shadow" style="max-width: 500px;">
            <h4>Tambah Produk</h4>
            <form method="POST">
                <input type="text" name="nama" class="form-control mb-3" placeholder="Nama Alat" required>
                <select name="kat" class="form-control mb-3">
                    <option value="Tennis">Tennis</option>
                    <option value="Padel">Padel</option>
                </select>
                <input type="number" name="harga" class="form-control mb-3" placeholder="Harga" required>
                <input type="text" name="img" class="form-control mb-3" placeholder="Nama file gambar (misal: bola.jpg)" required>
                <textarea name="desc" class="form-control mb-3" placeholder="Deskripsi"></textarea>
                <button type="submit" name="simpan" class="btn btn-success w-100">Simpan</button>
            </form>
        </div>
    </div>
     <?php include 'footer.php'; ?>
</body>
</html>