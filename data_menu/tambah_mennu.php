<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "INSERT INTO menu VALUES ('$id','$nama','$harga','$kategori')");

    header("Location: index_menu.php");
}
?>

<h2>Tambah Menu</h2>

<form method="POST">
    ID Menu: <br>
    <input type="text" name="id" required><br><br>

    Nama Menu: <br>
    <input type="text" name="nama" required><br><br>

    Harga: <br>
    <input type="number" name="harga" required><br><br>

    Kategori: <br>
    <select name="kategori">
        <option value="Makanan">Makanan</option>
        <option value="Minuman">Minuman</option>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<br>
<a href="index_menu.php">⬅ Kembali</a>