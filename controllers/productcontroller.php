<?php

// ambil semua product
function select_all_products() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM product ORDER BY id DESC");
    return $stmt->fetchAll();
}

// delete product by id
function delete_product(int $id): int {
    global $pdo;
    // hapus image
    $stmt = $pdo->prepare("SELECT foto FROM product WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    if ($row && !empty($row['foto'])) {
        $path = __DIR__ . '/../assets/img/' . $row['foto'];
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM product WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->rowCount();
}

// create product
function create_product($post, $files): int {
    global $pdo;
    require_once __DIR__ . '/../models/functions.php';

    $nama = isset($post['nama']) ? trim($post['nama']) : '';
    $jumlah = isset($post['jumlah']) ? (int)$post['jumlah'] : 0;
    $harga = isset($post['harga']) ? (int)$post['harga'] : 0;

    $fotoNama = upload_file_product();
    if (!$fotoNama) return 0;

    $sql = "INSERT INTO product (nama, jumlah, harga, foto, created_at) VALUES (:nama, :jumlah, :harga, :foto, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':jumlah' => $jumlah,
        ':harga' => $harga,
        ':foto' => $fotoNama
    ]);

    return $stmt->rowCount();
}

// update product
function update_product($post, $files): int {
    global $pdo;
    require_once __DIR__ . '/../models/functions.php';

    $id = isset($post['id']) ? (int)$post['id'] : 0;
    $nama = isset($post['nama']) ? trim($post['nama']) : '';
    $jumlah = isset($post['jumlah']) ? (int)$post['jumlah'] : 0;
    $harga = isset($post['harga']) ? (int)$post['harga'] : 0;

    // ambil data lama
    $stmt = $pdo->prepare("SELECT foto FROM product WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    $oldFoto = $row['foto'] ?? null;

    $newFoto = $oldFoto;

    // jika ada file baru diupload
    if (isset($files['foto']) && $files['foto']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_file_product();
        if ($uploaded) {
            // hapus old image
            if ($oldFoto) {
                $path = __DIR__ . '/../assets/img/' . $oldFoto;
                if (file_exists($path)) @unlink($path);
            }
            $newFoto = $uploaded;
        }
    }

    $sql = "UPDATE product SET nama = :nama, jumlah = :jumlah, harga = :harga, foto = :foto WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':jumlah' => $jumlah,
        ':harga' => $harga,
        ':foto' => $newFoto,
        ':id' => $id
    ]);

    return $stmt->rowCount();
}
