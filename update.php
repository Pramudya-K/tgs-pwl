<?php
require 'koneksi.php';

// Ambil data lama
$id = (int)($_GET['id'] ?? 0);
if ($id<=0) { header("Location: select.php"); exit; }

$stmt = mysqli_prepare($conn, "SELECT id,kode_barang,nama_barang,harga,stok,kategori FROM barang WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
if (!$row) { header("Location: select.php"); exit; }

// Proses update
$err = "";
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $kode = trim($_POST['kode_barang'] ?? '');
  $nama = trim($_POST['nama_barang'] ?? '');
  $harga= (string)($_POST['harga'] ?? '0');
  $stok = (string)($_POST['stok'] ?? '0');
  $kat  = trim($_POST['kategori'] ?? '');

  if ($kode===''||$nama===''||$kat==='') {
    $err = "Semua field wajib diisi.";
  } else {
    $hargaF = is_numeric($harga) ? (float)$harga : 0;
    $stokI  = is_numeric($stok)  ? (int)$stok   : 0;
    $stmt2 = mysqli_prepare($conn, "UPDATE barang SET kode_barang=?, nama_barang=?, harga=?, stok=?, kategori=? WHERE id=?");
    mysqli_stmt_bind_param($stmt2, "ssdisi", $kode,$nama,$hargaF,$stokI,$kat,$id);
    if (mysqli_stmt_execute($stmt2)) {
      header("Location: select.php"); exit;
    } else {
      $err = (mysqli_errno($conn)==1062) ? "Kode barang bentrok dengan data lain." : "Gagal update: ".mysqli_error($conn);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f6f7fb; margin:30px;}
    .wrap{max-width:720px;margin:0 auto;background:#fff;padding:16px 18px;border-radius:12px;border:1px solid #eee}
    label{display:block; margin:10px 0 6px}
    input{width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:10px}
    .row{display:flex; gap:10px} .row>div{flex:1}
    .btn{padding:10px 14px; border:0; border-radius:10px; background:#2563eb; color:#fff; cursor:pointer}
    .muted{color:#666}
    .alert{padding:10px 12px; border-radius:10px; margin-bottom:10px}
    .alert.err{background:#fee2e2; color:#991b1b; border:1px solid #fecaca}
  </style>
</head>
<body>
<div class="wrap">
  <h2>Edit Barang</h2>
  <?php if($err): ?><div class="alert err"><?=$err?></div><?php endif; ?>
  <form method="post">
    <label>Kode Barang</label>
    <input type="text" name="kode_barang" required value="<?=htmlspecialchars($_POST['kode_barang'] ?? $row['kode_barang'])?>">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required value="<?=htmlspecialchars($_POST['nama_barang'] ?? $row['nama_barang'])?>">
    <div class="row">
      <div>
        <label>Harga (Rp)</label>
        <input type="number" step="0.01" name="harga" required value="<?=htmlspecialchars($_POST['harga'] ?? $row['harga'])?>">
      </div>
      <div>
        <label>Stok</label>
        <input type="number" step="1" name="stok" required value="<?=htmlspecialchars($_POST['stok'] ?? $row['stok'])?>">
      </div>
    </div>
    <label>Kategori</label>
    <input type="text" name="kategori" required value="<?=htmlspecialchars($_POST['kategori'] ?? $row['kategori'])?>">
    <div style="margin-top:12px; display:flex; gap:10px">
      <button class="btn" type="submit">Simpan Perubahan</button>
      <a class="btn" style="background:#e5e7eb;color:#111" href="select.php">Batal</a>
    </div>
  </form>
</div>
</body>
</html>
