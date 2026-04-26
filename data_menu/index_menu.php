<?php
include '../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM menu");
?>

<h2>Data Menu</h2>
<a href="tambah_mennu.php">+ Tambah</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama Menu</th>
    <th>Harga</th>
    <th>Kategori</th>
    <th>Aksi</th>
</tr>

<?php
if(mysqli_num_rows($data) > 0){
    $no = 1;
    while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_menu']; ?></td>
    <td><?= $row['harga']; ?></td>
    <td><?= $row['kategori']; ?></td>
    <td>
        <a href="edit_menu.php?id=<?= $row['id_menu']; ?>">Edit</a>
        <a href="hapus_menu.php?id=<?= $row['id_menu']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
<?php } } else { ?>
<tr>
    <td colspan="5">Belum ada data</td>
</tr>
<?php } ?>

</table>

<br>
<a href="../data_pesanan/index_pesanan.php">⬅ Kembali</a>