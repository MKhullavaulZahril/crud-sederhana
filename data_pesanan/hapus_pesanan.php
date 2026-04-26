<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM pesanan WHERE id_pesanan='$id'");

header("Location: index_pesanan.php");
?>