<?php
session_start();

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid");
}

$id = (int) $_GET['id'];

// Cek data apakah ada
$cek = mysqli_query($conn, "SELECT id FROM pemesanan WHERE id = $id");

if (mysqli_num_rows($cek) == 0) {
    die("Data tidak ditemukan");
}

// Proses hapus
$hapus = mysqli_query($conn, "DELETE FROM pemesanan WHERE id = $id");

if ($hapus) {
    header("Location: data_pesanan.php?hapus=sukses");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
