<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko";

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_errno) die("Gagal konek MySQL: ".$mysqli->connect_error);

$mysqli->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")
  or die("Gagal create DB: ".$mysqli->error);

$mysqli->select_db($db);

$sql = "CREATE TABLE IF NOT EXISTS barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_barang VARCHAR(30) NOT NULL UNIQUE,
  nama_barang VARCHAR(120) NOT NULL,
  harga DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  stok INT NOT NULL DEFAULT 0,
  kategori VARCHAR(60) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$mysqli->query($sql) or die("Gagal create table: ".$mysqli->error);

echo "✅ Database & tabel siap. <a href='select.php'>Ke Data Barang</a>";
