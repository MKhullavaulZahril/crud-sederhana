<?php
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM karyawan WHERE id_karyawan='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $nama = $_POST['nama'];
    $shift = $_POST['shift'];

    mysqli_query($conn, "UPDATE karyawan SET nama_karyawan='$nama', shift='$shift' WHERE id_karyawan='$id'");

    header("Location: index_karyawan.php");
}
?>

<h2>Edit Karyawan</h2>

<form method="POST">
    ID: <br>
    <input type="text" value="<?= $row['id_karyawan']; ?>" disabled><br><br>

    Nama: <br>
    <input type="text" name="nama" value="<?= $row['nama_karyawan']; ?>"><br><br>

    Shift: <br>
    <select name="shift">
        <option <?= $row['shift']=='Pagi'?'selected':'' ?>>Pagi</option>
        <option <?= $row['shift']=='Malam'?'selected':'' ?>>Malam</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>

<br>
<a href="index_pesanan.php">⬅ Kembali</a>