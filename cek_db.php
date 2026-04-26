<?php
$host = "localhost";
$user = "root";
$pass = "";

// Koneksi tanpa memilih database
$conn = mysqli_connect($host, $user, $pass);

if (!$conn) {
    die("Koneksi ke MySQL gagal: " . mysqli_connect_error());
}

echo "<h3>Koneksi ke server MySQL berhasil!</h3>";
echo "<strong>Daftar Database yang benar-benar terbaca oleh PHP saat ini:</strong><br><ul>";

$result = mysqli_query($conn, "SHOW DATABASES");
while ($row = mysqli_fetch_array($result)) {
    echo "<li>" . htmlspecialchars($row[0]) . "</li>";
}
echo "</ul>";
?>
