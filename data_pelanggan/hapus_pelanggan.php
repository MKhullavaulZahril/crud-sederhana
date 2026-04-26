<?php
include '../koneksi.php';

$id = $_GET['id'];

$q = mysqli_query($conn, "SELECT id_pesanan FROM pesanan WHERE id_pelanggan='$id'");
while($r = mysqli_fetch_assoc($q)){
    $idp = $r['id_pesanan'];
    mysqli_query($conn, "DELETE FROM detail_pesanan WHERE id_pesanan='$idp'");
}
mysqli_query($conn, "DELETE FROM pesanan WHERE id_pelanggan='$id'");
mysqli_query($conn, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");

header("Location: index_pelanggan.php");
?>