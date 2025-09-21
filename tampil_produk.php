<?php
$koneksi = mysqli_connect("localhost", "root", "", "toko_ella");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk DESC");
?>

<h2>📋 Daftar Produk</h2>
<table border="1" cellspacing="0" cellpadding="8" style="border-collapse: collapse; width: 100%;">
    <tr style="background: #f2f2f2; text-align: center;">
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Deskripsi</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Status</th>
    </tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td align="center"><?php echo $row['id_produk']; ?></td>
        <td><?php echo $row['nama_produk']; ?></td>
        <td><?php echo $row['deskripsi']; ?></td>
        <td align="center"><?php echo $row['kategori']; ?></td>
        <td align="right">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
        <td align="center"><?php echo $row['stok']; ?></td>
        <td align="center"><?php echo ucfirst($row['status']); ?></td>
    </tr>
<?php } ?>
</table>


