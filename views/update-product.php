<?php
require_once __DIR__ . '/../models/config.php';
require_once __DIR__ . '/../models/functions.php';
require_once __DIR__ . '/../controllers/productcontroller.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

// ambil data produk
global $pdo;
$stmt = $pdo->prepare("SELECT * FROM product WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

$title = 'Ubah Produk';
include __DIR__ . '/../templates/header.php';

if (isset($_POST['ubah'])) {
    if (update_product($_POST, $_FILES) > 0) {
        echo "<script>
                alert('Data produk berhasil diubah!');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data produk gagal diubah atau tidak ada perubahan!');
                document.location.href = 'index.php';
              </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Ubah Produk</h1>
    <hr>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id']; ?>">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Produk</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($product['nama']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?= htmlspecialchars($product['jumlah']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" value="<?= htmlspecialchars($product['harga']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto Produk (kosongkan jika tidak ingin mengganti)</label>
            <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg,.png">
            <div class="mt-2">
                <img src="../assets/img/<?= htmlspecialchars($product['foto']); ?>" alt="foto" class="img-thumbnail" style="width:80px;">
            </div>
        </div>
        <button type="button" class="btn btn-secondary float-start" onclick="location.href='index.php'">Kembali</button>
        <button type="submit" name="ubah" class="btn btn-primary float-end">Simpan</button>
    </form>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
