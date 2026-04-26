<?php
include '../koneksi.php';

$id = $_GET['id'];

// ambil data lama
$data = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id'");
$row = mysqli_fetch_assoc($data);

// ambil data untuk dropdown
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
$karyawan = mysqli_query($conn, "SELECT * FROM karyawan");
$metode = mysqli_query($conn, "SELECT * FROM metode");

if(isset($_POST['update'])){
    $id_pelanggan = $_POST['pelanggan'];
    $id_karyawan = $_POST['karyawan'];
    $id_metode = $_POST['metode'];
    $total = $_POST['total'];

    mysqli_query($conn, "
    UPDATE pesanan SET
        id_pelanggan='$id_pelanggan',
        id_karyawan='$id_karyawan',
        id_metode='$id_metode',
        total='$total'
    WHERE id_pesanan='$id'
    ");

    header("Location: index_pesanan.php");
}
?>

<h2>Edit Pesanan</h2>

<form method="POST">

ID Pesanan:
<br>
<input type="text" value="<?= $row['id_pesanan']; ?>" disabled>
<br><br>

Pelanggan:
<br>
<select name="pelanggan">
<?php while($p = mysqli_fetch_assoc($pelanggan)){ ?>
<option value="<?= $p['id_pelanggan']; ?>"
<?= $p['id_pelanggan'] == $row['id_pelanggan'] ? 'selected' : '' ?>>
<?= $p['nama']; ?>
</option>
<?php } ?>
</select>
<br><br>

Karyawan:
<br>
<select name="karyawan">
<?php while($k = mysqli_fetch_assoc($karyawan)){ ?>
<option value="<?= $k['id_karyawan']; ?>"
<?= $k['id_karyawan'] == $row['id_karyawan'] ? 'selected' : '' ?>>
<?= $k['nama_karyawan']; ?>
</option>
<?php } ?>
</select>
<br><br>

Metode:
<br>
<select name="metode">
<?php while($m = mysqli_fetch_assoc($metode)){ ?>
<option value="<?= $m['id_metode']; ?>"
<?= $m['id_metode'] == $row['id_metode'] ? 'selected' : '' ?>>
<?= $m['pembayaran'] ?? $m['Pembayaran'] ?? ''; ?>
</option>
<?php } ?>
</select>
<br><br>

Total:
<br>
<input type="number" name="total" value="<?= $row['total']; ?>">
<br><br>

<button type="submit" name="update">Update</button>

</form>

<br>
<a href="index_pesanan.php">Kembali</a>