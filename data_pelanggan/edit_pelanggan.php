<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $alamat = $_POST['Alamat'];

    mysqli_query($conn, "UPDATE pelanggan SET nama='$nama', alamat='$Alamat' WHERE id_pelanggan='$id'");

    header("Location: index_pelanggan.php");
}
?>

<h2>Edit Pelanggan</h2>

<form method="POST">
    ID: <br>
    <input type="text" value="<?= $row['id_pelanggan']; ?>" disabled><br><br>

    Nama: <br>
    <input type="text" name="nama" value="<?= $row['nama']; ?>" required><br><br>

    Alamat: <br>
    <input type="text" name="Alamat" value="<?= $row['Alamat']; ?>" required><br><br>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="index_pelanggan.php">⬅ Kembali</a>