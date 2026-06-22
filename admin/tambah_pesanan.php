<?php
session_start();
include "../koneksi.php";

if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO pemesanan
    (nama, destinasi, jumlah_tiket, tanggal_kunjungan)
    VALUES (
        '$_POST[nama]',
        '$_POST[destinasi]',
        '$_POST[jumlah]',
        '$_POST[tanggal]'
    )");

    header("Location: data_pesanan.php");
}
?>

<h2>Tambah Pesanan</h2>
<form method="POST">
  <input name="nama" placeholder="Nama" required><br><br>
  <select name="destinasi">
    <option>Taman Nasional Komodo</option>
    <option>Pulau Padar</option>
    <option>Pink Beach</option>
  </select><br><br>
  <input type="number" name="jumlah" required><br><br>
  <input type="date" name="tanggal" required><br><br>
  <button name="simpan">Simpan</button>
</form>
