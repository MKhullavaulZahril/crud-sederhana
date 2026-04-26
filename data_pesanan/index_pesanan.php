<?php 
include '../koneksi.php';

/* =======================
   PROSES TAMBAH
======================= */
if(isset($_POST['simpan'])){
    $pelanggan = $_POST['pelanggan'];
    $karyawan  = $_POST['karyawan'];
    $metode    = $_POST['metode'];
    $menu      = $_POST['menu'];
    $jumlah    = $_POST['jumlah'];

    // ambil harga
    $m = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM menu WHERE id_menu='$menu'"));
    $subtotal = $m['harga'] * $jumlah;

    // simpan pesanan
    mysqli_query($conn, "
        INSERT INTO pesanan (id_pelanggan,id_karyawan,id_metode,total)
        VALUES ('$pelanggan','$karyawan','$metode','$subtotal')
    ");

    $id_pesanan = mysqli_insert_id($conn);

    // detail
    mysqli_query($conn, "
        INSERT INTO detail_pesanan (id_pesanan,id_menu,jumlah,subtotal)
        VALUES ('$id_pesanan','$menu','$jumlah','$subtotal')
    ");

    header("Location: index_pesanan.php");
}


/* =======================
   PROSES HAPUS
======================= */
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    mysqli_query($conn, "DELETE FROM detail_pesanan WHERE id_pesanan='$id'");
    mysqli_query($conn, "DELETE FROM pesanan WHERE id_pesanan='$id'");

    header("Location: index_pesanan.php");
}


/* =======================
   FILTER
======================= */
$where = "";
if(isset($_GET['pelanggan']) && $_GET['pelanggan'] != ""){
    $id = $_GET['pelanggan'];
    $where = "WHERE p.id_pelanggan='$id'";
}


/* =======================
   QUERY JOIN (FIX)
======================= */
$query = mysqli_query($conn, "
SELECT 
    p.id_pesanan,
    k.nama_karyawan,
    pl.nama AS pelanggan,
    GROUP_CONCAT(m.nama_menu SEPARATOR ', ') AS menu,
    me.Pembayaran,
    p.total
FROM pesanan p
JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
JOIN karyawan k ON p.id_karyawan = k.id_karyawan
JOIN metode me ON p.id_metode = me.id_metode
JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
JOIN menu m ON dp.id_menu = m.id_menu
$where
GROUP BY p.id_pesanan
ORDER BY p.id_pesanan DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Pesanan</title>
</head>

<body>

<h1 style="text-align:center;">Data Pesanan</h1>
<hr>

<!-- NAVIGASI -->
<div style="text-align:center; margin-bottom:20px;">
    <a href="../data_pelanggan/index_pelanggan.php">Data Pelanggan</a> |
    <a href="../data_karyawan/index_karyawan.php">Data Karyawan</a> |
    <a href="../data_menu/index_menu.php">Data Menu</a> |
    <a href="../metode/index_metode.php">Metode</a>
</div>

<!-- TOMBOL TAMBAH -->
<div style="margin:20px;">
    <a href="?tambah=1">+ Tambah Pesanan</a>
</div>

<!-- FORM TAMBAH -->
<?php if(isset($_GET['tambah'])){ ?>
<form method="POST" style="margin:20px; background:#eee; padding:15px;">

Pelanggan:
<select name="pelanggan" required>
<?php
$p = mysqli_query($conn, "SELECT * FROM pelanggan");
while($row = mysqli_fetch_assoc($p)){
?>
<option value="<?= $row['id_pelanggan']; ?>"><?= $row['nama']; ?></option>
<?php } ?>
</select>
<br><br>

Karyawan:
<select name="karyawan" required>
<?php
$k = mysqli_query($conn, "SELECT * FROM karyawan");
while($row = mysqli_fetch_assoc($k)){
?>
<option value="<?= $row['id_karyawan']; ?>"><?= $row['nama_karyawan']; ?></option>
<?php } ?>
</select>
<br><br>

Metode:
<select name="metode" required>
<?php
$m = mysqli_query($conn, "SELECT * FROM metode");
while($row = mysqli_fetch_assoc($m)){
?>
<option value="<?= $row['id_metode']; ?>">
<?= $row['pembayaran'] ?? $row['Pembayaran'] ?? ''; ?>
</option>
<?php } ?>
</select>
<br><br>

Menu:
<select name="menu" required>
<?php
$menu = mysqli_query($conn, "SELECT * FROM menu");
while($row = mysqli_fetch_assoc($menu)){
?>
<option value="<?= $row['id_menu']; ?>"><?= $row['nama_menu']; ?></option>
<?php } ?>
</select>
<br><br>

Jumlah:
<input type="number" name="jumlah" required>
<br><br>

<button type="submit" name="simpan">Simpan</button>

</form>
<?php } ?>


<!-- FILTER -->
<form method="GET" style="margin:20px;">
Filter Pelanggan:
<select name="pelanggan">
<option value="">-- Semua --</option>
<?php
$p = mysqli_query($conn, "SELECT * FROM pelanggan");
while($row = mysqli_fetch_assoc($p)){
?>
<option value="<?= $row['id_pelanggan']; ?>"><?= $row['nama']; ?></option>
<?php } ?>
</select>

<button type="submit">Cari</button>
<a href="index_pesanan.php">Reset</a>
</form>


<!-- TABEL -->
<table border="1" width="100%" cellpadding="10">
<tr>
    <th>No</th>
    <th>ID</th>
    <th>Karyawan</th>
    <th>Pelanggan</th>
    <th>Menu</th>
    <th>Metode</th>
    <th>Total</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
if(mysqli_num_rows($query) > 0){
    while($row = mysqli_fetch_assoc($query)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['id_pesanan']; ?></td>
    <td><?= $row['nama_karyawan']; ?></td>
    <td><?= $row['pelanggan']; ?></td>
    <td><?= $row['menu']; ?></td>
    <td><?= $row['Pembayaran']; ?></td>
    <td><?= $row['total']; ?></td>
    <td>
        <a href="edit_pesanan.php?id=<?= $row['id_pesanan']; ?>">Edit</a> | 
        <a href="?hapus=<?= $row['id_pesanan']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
<?php } } else { ?>
<tr>
    <td colspan="8" style="text-align:center;">Belum ada data</td>
</tr>
<?php } ?>

</table>

</body>
</html>