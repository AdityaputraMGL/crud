<?php
require_once __DIR__ . '/../models/config.php';
require_once __DIR__ . '/../controllers/productcontroller.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    if (delete_product($id) > 0) {
        echo "<script>
                alert('Data Barang Berhasil Dihapus');
                document.location.href = 'index.php';
                </script>";
    } else {
        echo "<script>
                alert('Data Barang Gagal Dihapus');
                document.location.href = 'index.php';
                </script>";
    }
} else {
    header('Location: index.php');
}
