<?php
require_once __DIR__ . '/../models/config.php';
require_once __DIR__ . '/../models/functions.php';
require_once __DIR__ . '/../controllers/productcontroller.php';

$title = 'Tambah Produk';
include __DIR__ . '/../templates/header.php';

if (isset($_POST['tambah'])) {
    if (create_product($_POST, $_FILES) > 0) {
        echo "<script>
                alert('Data produk berhasil ditambahkan!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data produk gagal ditambahkan!');
                document.location.href = 'index.php';
              </script>";
    }
}
?>
<div class="container mt-5">
    <h1>Tambah Produk</h1>
    <hr>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" required>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto Produk</label>
            <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png" required>
        </div>
        <button type="button" class="btn btn-secondary float-start" onclick="location.href='index.php'">Kembali</button>
        <button type="submit" name="tambah" class="btn btn-primary float-end">Tambah</button>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
