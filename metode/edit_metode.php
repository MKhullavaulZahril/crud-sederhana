<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM metode WHERE id_metode='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $bayar = $_POST['bayar'];
    $jenis = $_POST['jenis'];

    mysqli_query($conn, "
    UPDATE metode 
    SET Pembayaran='$bayar', jenis_pesanan='$jenis' 
    WHERE id_metode='$id'
    ");

    header("Location: index_metode.php");
}
?>

<h2>Edit Metode</h2>

<form method="POST">

Metode Pembayaran:
<br>
<select name="bayar">
    <option <?= ($row['pembayaran'] ?? $row['Pembayaran'] ?? '') == 'Cash' ? 'selected' : '' ?>>Cash</option>
    <option <?= ($row['pembayaran'] ?? $row['Pembayaran'] ?? '') == 'QRIS' ? 'selected' : '' ?>>QRIS</option>
</select>
<br><br>

Jenis Pesanan:
<br>
<select name="jenis">
    <option <?= $row['jenis_pesanan']=='Dine In'?'selected':'' ?>>Dine In</option>
    <option <?= $row['jenis_pesanan']=='Take Away'?'selected':'' ?>>Take Away</option>
</select>
<br><br>

<button type="submit" name="update">Update</button>

</form>

<br>
<a href="index_metode.php">⬅ Kembali</a>