<?php
require_once __DIR__ . '/../models/config.php';
require_once __DIR__ . '/../models/functions.php';
require_once __DIR__ . '/../controllers/productcontroller.php';

$title = 'Daftar Produk';
include __DIR__ . '/../templates/header.php';

$data_product = select_all_products();
?>

<div class="container mt-4">
  <h1 class="fs-4 mb-3"><i class="fas fa-archive me-2"></i> Data Produk</h1>
  <a href="create-product.php" class="btn btn-primary mb-3">
    <i class="far fa-plus-square me-1"></i> Tambah Produk
  </a>

  <div class="table-responsive shadow-sm rounded">
    <table id="table" class="table table-bordered table-striped align-middle w-100">
      <thead class="table-dark text-center">
        <tr>
          <th>No</th>
          <th>Foto</th>
          <th>Nama</th>
          <th>Jumlah</th>
          <th>Harga</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($data_product as $product): ?>
        <tr>
          <td class="text-center"><?= $no++; ?></td>
          <td class="text-center">
            <img src="../assets/img/<?= htmlspecialchars($product['foto']); ?>" alt="foto" class="img-thumbnail product-img">
          </td>
          <td><?= htmlspecialchars($product['nama']); ?></td>
          <td class="text-center"><?= htmlspecialchars($product['jumlah']); ?></td>
          <td><?= htmlspecialchars(format_rupiah((int)$product['harga'])); ?></td>
          <td class="small text-muted"><?= htmlspecialchars(date('d/m/Y | H:i:s', strtotime($product['created_at']))); ?></td>
          <td class="text-center">
            <div class="d-flex flex-wrap justify-content-center gap-1">
              <a href="update-product.php?id=<?= $product['id']; ?>" class="btn btn-success btn-sm">
                <i class="far fa-edit"></i>
              </a>
              <a href="delete-product.php?id=<?= $product['id']; ?>"
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Yakin mau dihapus?');">
                <i class="fas fa-trash-alt"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
