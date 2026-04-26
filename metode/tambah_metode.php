<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $bayar = $_POST['bayar'];
    $jenis = $_POST['jenis'];

    mysqli_query($conn, "
    INSERT INTO metode (Pembayaran, jenis_pesanan) 
    VALUES ('$bayar','$jenis')
    ");

    header("Location: index_metode.php");
}
?>

<h2>Tambah Metode</h2>

<form method="POST">

Metode Pembayaran:
<br>
<select name="bayar">
    <option value="Cash">Cash</option>
    <option value="QRIS">QRIS</option>
</select>
<br><br>

Jenis Pesanan:
<br>
<select name="jenis">
    <option value="Dine In">Dine In</option>
    <option value="Take Away">Take Away</option>
</select>
<br><br>

<button type="submit" name="simpan">Simpan</button>

</form>

<br>
<a href="index_metode.php">⬅ Kembali</a>