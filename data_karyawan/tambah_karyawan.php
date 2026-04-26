<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $shift = $_POST['shift'];

    mysqli_query($conn, "INSERT INTO karyawan VALUES ('$id','$nama','$shift')");

    header("Location: index_karyawan.php");
}
?>

<h2>Tambah Karyawan</h2>

<form method="POST">
    ID: <br>
    <input type="text" name="id" required><br><br>

    Nama: <br>
    <input type="text" name="nama" required><br><br>

    Shift: <br>
    <select name="shift">
        <option value="Pagi">Pagi</option>
        <option value="Malam">Malam</option>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<br>
<a href="index_pesanan.php">⬅ Kembali</a>