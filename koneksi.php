<?php
// Konfigurasi MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko";

// Koneksi ke MySQL + pilih database
$conn = mysqli_connect($host, $user, $pass, $db);

// Jika DB belum ada, arahkan untuk jalankan create_db.php
if (!$conn) {
  die("Gagal konek MySQL. Pesan: " . mysqli_connect_error());
}
?>
