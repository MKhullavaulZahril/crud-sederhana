<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM menu WHERE id_menu='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "UPDATE menu SET nama_menu='$nama', harga='$harga', kategori='$kategori' WHERE id_menu='$id'");

    header("Location: index_menu.php");
}
?>

<h2>Edit Menu</h2>

<form method="POST">
    ID Menu: <br>
    <input type="text" value="<?= $row['id_menu']; ?>" disabled><br><br>

    Nama Menu: <br>
    <input type="text" name="nama" value="<?= $row['nama_menu']; ?>"><br><br>

    Harga: <br>
    <input type="number" name="harga" value="<?= $row['harga']; ?>"><br><br>

    Kategori: <br>
    <select name="kategori">
        <option <?= $row['kategori']=='Makanan'?'selected':'' ?>>Makanan</option>
        <option <?= $row['kategori']=='Minuman'?'selected':'' ?>>Minuman</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="index_pesanan.php">⬅ Kembali</a>