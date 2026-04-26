<?php
include '../koneksi.php';

$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT id_pesanan FROM pesanan WHERE id_karyawan='$id'");
while($r = mysqli_fetch_assoc($q)){
    $idp = $r['id_pesanan'];
    mysqli_query($conn, "DELETE FROM detail_pesanan WHERE id_pesanan='$idp'");
}
mysqli_query($conn, "DELETE FROM pesanan WHERE id_karyawan='$id'");
mysqli_query($conn, "DELETE FROM karyawan WHERE id_karyawan='$id'");

header("Location: index_karyawan.php");
?>