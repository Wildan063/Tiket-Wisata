<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// Query data pemesanan
$query = "SELECT * FROM pemesanan ORDER BY waktu_pesan DESC";
$data  = mysqli_query($conn, $query);

// Cek error query
if (!$data) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pemesanan Tiket</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    font-family: Poppins, Arial, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 20px;
}

h2 {
    color: #333;
}

a {
    text-decoration: none;
    color: #0b4bed;
    font-weight: 500;
}

a:hover {
    text-decoration: underline;
}

.menu {
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

table th {
    background-color: #0b4bed;
    color: #fff;
}

table th, table td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.aksi a {
    margin: 0 5px;
}
</style>
</head>

<body>

<h2>Data Pemesanan Tiket</h2>

<div class="menu">
    <a href="tambah_pesanan.php">+ Tambah Pesanan</a> |
    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
</div>

<table>
<tr>
  <th>No</th>
  <th>Nama</th>
  <th>Destinasi</th>
  <th>Jumlah Tiket</th>
  <th>Tanggal Kunjungan</th>
  <th>Aksi</th>
</tr>

<?php if (mysqli_num_rows($data) > 0) { ?>
<?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
<tr>
  <td><?= $no++ ?></td>
  <td><?= htmlspecialchars($d['nama']) ?></td>
  <td><?= htmlspecialchars($d['destinasi']) ?></td>
  <td><?= (int)$d['jumlah_tiket'] ?></td>
  <td>
<?php
$tanggal = $d['tanggal_kunjungan'];

$bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'
];

$pecah = explode('-', $tanggal);
echo $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
?>
</td>

  <td class="aksi">
    <a href="edit_pesanan.php?id=<?= $d['id'] ?>">Edit</a> |
    <a href="hapus_pesanan.php?id=<?= $d['id'] ?>"
       onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
  </td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
  <td colspan="6">Data pemesanan belum tersedia</td>
</tr>
<?php } ?>

</table>

</body>
</html>
