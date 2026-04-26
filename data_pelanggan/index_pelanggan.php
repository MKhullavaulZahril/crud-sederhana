<?php
include '../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM pelanggan");
?>

<h2>Data Pelanggan</h2>
<a href="tambah_pelanggan.php">+ Tambah</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>

<?php
if(mysqli_num_rows($data) > 0){
    $no = 1;
    while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['alamat'] ?? $row['Alamat'] ?? ''; ?></td>
    <td>
        <a href="edit_pelanggan.php?id=<?= $row['id_pelanggan']; ?>">Edit</a>
        <a href="hapus_pelanggan.php?id=<?= $row['id_pelanggan']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
<?php } } else { ?>
<tr>
    <td colspan="3">Belum ada data</td>
</tr>
<?php } ?>

</table>

<br>
<a href="../data_pesanan/index_pesanan.php">⬅ Kembali</a>