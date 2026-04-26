<?php
include '../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM metode");
?>

<h2>Data Metode</h2>
<a href="tambah_metode.php">+ Tambah</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Pembayaran</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;
if(mysqli_num_rows($data) > 0){
    while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['pembayaran'] ?? $row['Pembayaran'] ?? $row['Metode_pembayaran'] ?? ''; ?></td>
    <td>
        <a href="edit_metode.php?id=<?= $row['id_metode']; ?>">Edit</a>
        <a href="hapus_metode.php?id=<?= $row['id_metode']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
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