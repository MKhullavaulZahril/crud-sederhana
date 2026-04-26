<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['Alamat'];

    mysqli_query($conn, "INSERT INTO pelanggan (id_pelanggan,nama,Alamat) 
    VALUES ('$id','$nama','$alamat')");

    header("Location: index_pelanggan.php");
}
?>

<h2>Tambah Pelanggan</h2>

<form method="POST">
    ID: <br>
    <input type="text" name="id" required><br><br>

    Nama: <br>
    <input type="text" name="nama" required><br><br>

    Alamat: <br>
    <input type="text" name="Alamat" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<br>
<a href="index_pesanan.php">⬅ Kembali</a>