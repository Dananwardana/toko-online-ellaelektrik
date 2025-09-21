<?php
include "Form.php";

$form = new Form("proses.php", "Simpan Produk");

// inputan text
$form->addText("nama_produk", "Nama Produk");

// textarea
$form->addTextarea("deskripsi", "Deskripsi Produk");

// dropdown
$form->addDropdown("kategori", "Kategori", array(
    "peralatan" => "Peralatan Rumah Tangga",
    "elektronikdapur" => "Elektronik Dapur",
    "aksesoris" => "Aksesoris",
    "kelistrikan" => "Kelistrikan"
));

// text untuk harga dan stok
$form->addText("harga", "Harga");
$form->addText("stok", "Jumlah Stok");

// radio
$form->addRadio("status", "Status Produk", array(
    "aktif" => "Aktif",
    "nonaktif" => "Non Aktif"
));

// checkbox (misalnya fitur tambahan produk)
$form->addCheckbox("pembayaran", "Jenis Pembayaran", array(
    "emoney" => "e-Money",
    "cod"     => "COD",
    "ewallet"   => "e-Wallet"
));

$form->addPassword("password_input", "Password Input");

$form->displayForm();
?>
