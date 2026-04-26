<?php
include '../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM karyawan");
?>

<h2>Data Karyawan</h2>
<a href="tambah_karyawan.php">+ Tambah</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Shift</th>
    <th>Aksi</th>
</tr>

<?php
if(mysqli_num_rows($data) > 0){
    $no = 1;
    while($row = mysqli_fetch_assoc($data)){
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_karyawan']; ?></td>
    <td><?= $row['shift']; ?></td>
    <td>
        <a href="edit_karyawan.php?id=<?= $row['id_karyawan']; ?>">Edit</a>
        <a href="hapus_karyawan.php?id=<?= $row['id_karyawan']; ?>" onclick="return confirm('Yakin?')">Hapus</a>
    </td>
</tr>
<?php } } else { ?>
<tr>
    <td colspan="4">Belum ada data</td>
</tr>
<?php } ?>

</table>

<br>
<a href="../data_pesanan/index_pesanan.php">⬅ Kembali</a>