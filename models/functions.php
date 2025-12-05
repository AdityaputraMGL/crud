<?php
/**
 * Fungsi untuk mengupload file gambar produk
 */
function upload_file_product(): string|false
{
    // Ambil data file dari form
    $namaFile = $_FILES['foto']['name'] ?? '';
    $ukuranFile = $_FILES['foto']['size'] ?? 0;
    $error = $_FILES['foto']['error'] ?? 4;
    $tmpName = $_FILES['foto']['tmp_name'] ?? '';

    // Jika user tidak upload file sama sekali
    if ($error === 4) {
        echo "<script>
                alert('Silakan pilih gambar terlebih dahulu!');
                document.location.href = '../views/create-product.php';
              </script>";
        return false;
    }

    // Validasi ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>
                alert('Format file tidak valid! (hanya JPG, JPEG, PNG)');
                document.location.href = '../views/create-product.php';
              </script>";
        return false;
    }

    // Validasi ukuran file (maks 2 MB)
    if ($ukuranFile > 2_048_000) {
        echo "<script>
                alert('Ukuran file maksimal 2 MB!');
                document.location.href = '../views/create-product.php';
              </script>";
        return false;
    }

    // Buat nama unik agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiFile;

    // Pindahkan file ke folder tujuan
    $target = __DIR__ . '/../assets/img/' . $namaFileBaru;
    if (!is_dir(__DIR__ . '/../assets/img/')) {
        @mkdir(__DIR__ . '/../assets/img/', 0755, true);
    }

    if (move_uploaded_file($tmpName, $target)) {
        return $namaFileBaru;
    } else {
        echo "<script>
                alert('Gagal mengupload file!');
                document.location.href = '../views/create-product.php';
              </script>";
        return false;
    }
}

/**
 * Fungsi untuk menghapus file gambar lama (jika ada)
 * --------------------------------------------------
 * @param string $filename Nama file gambar yang akan dihapus
 */
function delete_old_image(string $filename): void
{
    $path = __DIR__ . '/../assets/img/' . $filename;

    if (file_exists($path)) {
        @unlink($path);
    }
}

/**
 * Fungsi untuk format harga ke bentuk Rupiah
 * ------------------------------------------
 * @param int $angka Harga dalam bentuk integer
 * @return string Format "Rp. 10.000"
 */
function format_rupiah(int $angka): string
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}
