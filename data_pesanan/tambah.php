<?php
include '../koneksi.php';

// ambil data master
$karyawan = mysqli_query($conn, "SELECT * FROM karyawan");
$menu = mysqli_query($conn, "SELECT * FROM menu");
$metode = mysqli_query($conn, "SELECT * FROM metode");

if(isset($_POST['simpan'])){
    $nama_pelanggan = $_POST['pelanggan'];
    $alamat         = $_POST['alamat'];
    $id_karyawan    = $_POST['karyawan'];
    $id_metode      = $_POST['metode'];
    $id_menu        = $_POST['menu'];
    $jumlah         = $_POST['jumlah'];

    // buat ID pelanggan
    $id_pelanggan = "P" . rand(100,999);

    // simpan pelanggan + alamat
    $q1 = mysqli_query($conn, "
        INSERT INTO pelanggan (id_pelanggan,nama,Alamat) 
        VALUES ('$id_pelanggan','$nama_pelanggan','$alamat')
    ");
    if(!$q1){ die(mysqli_error($conn)); }

    // ambil harga menu
    $m = mysqli_fetch_assoc(mysqli_query($conn, "SELECT harga FROM menu WHERE id_menu='$id_menu'"));
    $subtotal = $m['harga'] * $jumlah;

    // simpan pesanan
    $q2 = mysqli_query($conn, "
        INSERT INTO pesanan (id_pelanggan,id_karyawan,id_metode,total)
        VALUES ('$id_pelanggan','$id_karyawan','$id_metode','$subtotal')
    ");
    if(!$q2){ die(mysqli_error($conn)); }

    $id_pesanan = mysqli_insert_id($conn);

    // simpan detail
    $q3 = mysqli_query($conn, "
        INSERT INTO detail_pesanan (id_pesanan,id_menu,jumlah,subtotal)
        VALUES ('$id_pesanan','$id_menu','$jumlah','$subtotal')
    ");
    if(!$q3){ die(mysqli_error($conn)); }

    header("Location: index_pesanan.php");
}
?>

<h2>Tambah Pesanan</h2>

<form method="POST">

Nama Pelanggan:
<br>
<input type="text" name="pelanggan" required>
<br><br>

Alamat:
<br>
<input type="text" name="alamat" required>
<br><br>

Karyawan:
<br>
<select name="karyawan" required>
<?php while($k = mysqli_fetch_assoc($karyawan)){ ?>
<option value="<?= $k['id_karyawan']; ?>">
<?= $k['nama_karyawan']; ?>
</option>
<?php } ?>
</select>
<br><br>

Menu:
<br>
<select name="menu" required>
<?php while($m = mysqli_fetch_assoc($menu)){ ?>
<option value="<?= $m['id_menu']; ?>">
<?= $m['nama_menu']; ?>
</option>
<?php } ?>
</select>
<br><br>

Jumlah:
<br>
<input type="number" name="jumlah" required>
<br><br>

Metode:
<br>
<select name="metode" required>
<option value="">-- Pilih Metode --</option>
<?php while($me = mysqli_fetch_assoc($metode)){ ?>
<option value="<?= $me['id_metode']; ?>">
<?= $me['pembayaran'] ?? $me['Pembayaran'] ?? ''; ?>
</option>
<?php } ?>
</select>
<br><br>

<button type="submit" name="simpan">Simpan</button>

</form>

<br>
<a href="index_pesanan.php">⬅ Kembali</a>