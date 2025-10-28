<?php
require 'koneksi.php';

$err = $ok = "";
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $kode = trim($_POST['kode_barang'] ?? '');
  $nama = trim($_POST['nama_barang'] ?? '');
  $harga= (string)($_POST['harga'] ?? '0');
  $stok = (string)($_POST['stok'] ?? '0');
  $kat  = trim($_POST['kategori'] ?? '');

  if ($kode===''||$nama===''||$kat==='') {
    $err = "Kode, Nama, dan Kategori wajib diisi.";
  } else {
    $hargaF = is_numeric($harga) ? (float)$harga : 0;
    $stokI  = is_numeric($stok)  ? (int)$stok   : 0;
    $stmt = mysqli_prepare($conn, "INSERT INTO barang (kode_barang,nama_barang,harga,stok,kategori) VALUES (?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt, "ssdis", $kode,$nama,$hargaF,$stokI,$kat);
    if (mysqli_stmt_execute($stmt)) {
      header("Location: select.php"); exit;
    } else {
      $err = (mysqli_errno($conn)==1062) ? "Kode barang sudah terdaftar." : "Gagal insert: ".mysqli_error($conn);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Barang</title>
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
  <h2>Tambah Barang</h2>
  <?php if($err): ?><div class="alert err"><?=$err?></div><?php endif; ?>
  <form method="post">
    <label>Kode Barang</label>
    <input type="text" name="kode_barang" required placeholder="BRG-001" value="<?=htmlspecialchars($_POST['kode_barang'] ?? '')?>">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required placeholder="Mouse Wireless" value="<?=htmlspecialchars($_POST['nama_barang'] ?? '')?>">
    <div class="row">
      <div>
        <label>Harga (Rp)</label>
        <input type="number" step="0.01" name="harga" required placeholder="125000" value="<?=htmlspecialchars($_POST['harga'] ?? '')?>">
      </div>
      <div>
        <label>Stok</label>
        <input type="number" step="1" name="stok" required placeholder="10" value="<?=htmlspecialchars($_POST['stok'] ?? '')?>">
      </div>
    </div>
    <label>Kategori</label>
    <input type="text" name="kategori" required placeholder="Peripherals" value="<?=htmlspecialchars($_POST['kategori'] ?? '')?>">
    <div style="margin-top:12px; display:flex; gap:10px">
      <button class="btn" type="submit">Simpan</button>
      <a class="btn" style="background:#e5e7eb;color:#111" href="select.php">Batal</a>
    </div>
  </form>
  <p class="muted">Data tersimpan menggunakan prepared statements (aman dari SQL Injection).</p>
</div>
</body>
</html>
