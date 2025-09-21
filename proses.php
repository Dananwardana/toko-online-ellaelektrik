<?php
$koneksi = mysqli_connect("localhost", "root", "", "toko_ella");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['tombol'])) {
    $nama_produk     = $_POST['nama_produk'];
    $deskripsi       = $_POST['deskripsi'];
    $kategori        = $_POST['kategori'];
    $harga           = $_POST['harga'];
    $stok            = $_POST['stok'];
    $status          = $_POST['status'];

    // Checkbox pembayaran (jika ada lebih dari satu yang dipilih)
    $pembayaran      = isset($_POST['pembayaran']) ? implode(", ", $_POST['pembayaran']) : "";

    // Enkripsi password sebelum simpan
    $password_input  = password_hash($_POST['password_input'], PASSWORD_DEFAULT);

    // Simpan ke database
    $sql = "INSERT INTO produk 
            (nama_produk, deskripsi, kategori, harga, stok, status, fitur, password_input)
            VALUES 
            ('$nama_produk', '$deskripsi', '$kategori', '$harga', '$stok', '$status', '$pembayaran', '$password_input')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>
                alert('✅ Data produk berhasil disimpan.');
                window.location.href = 'index.php'; // redirect ke halaman utama
              </script>";
    } else {
        echo "<script>
                alert('❌ Error: " . mysqli_error($koneksi) . "');
                window.history.back();
              </script>";
    }
}

mysqli_close($koneksi);
?>
