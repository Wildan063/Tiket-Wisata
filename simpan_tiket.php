<?php
include "koneksi.php";

$nama      = mysqli_real_escape_string($conn, $_POST['nama']);
$destinasi = mysqli_real_escape_string($conn, $_POST['destinasi']);
$jumlah    = (int) $_POST['jumlah'];
$tanggal   = $_POST['tanggal'];

$query = "INSERT INTO pemesanan 
(nama, destinasi, jumlah_tiket, tanggal_kunjungan)
VALUES ('$nama', '$destinasi', $jumlah, '$tanggal')";

if (mysqli_query($conn, $query)) {
    header("Location: index.php?status=sukses");
    exit;
} else {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
}
?>
