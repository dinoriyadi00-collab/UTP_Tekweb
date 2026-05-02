<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if(isset($_POST['update'])) {
    $n = $_POST['nama']; $k = $_POST['kat']; $h = $_POST['harga']; $i = $_POST['img']; $d = $_POST['desc'];
    mysqli_query($conn, "UPDATE products SET name='$n', category='$k', price='$h', image='$i', description='$d' WHERE id=$id");
    header("Location: admin.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
    <?php include 'navbar.php'; ?>
    <div class="container mt-5">
        <div class="card p-4 shadow-sm mx-auto" style="max-width: 500px;">
            <h4 class="fw-bold mb-3 text-warning">Edit Item</h4>
            <form method="POST">
                <input type="text" name="nama" value="<?= $data['name'] ?>" class="form-control mb-3">
                <input type="number" name="harga" value="<?= $data['price'] ?>" class="form-control mb-3">
                <input type="text" name="img" value="<?= $data['image'] ?>" class="form-control mb-3">
                <button type="submit" name="update" class="btn btn-primary w-100">Simpan Perubahan</button>
            </form>
        </div>
    </div>
     <?php include 'footer.php'; ?>
</body>
</html>