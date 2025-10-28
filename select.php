<?php
require 'koneksi.php';

// Pencarian sederhana
$q = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM barang";
$params = [];
$bind   = "";

if ($q !== "") {
  $sql .= " WHERE kode_barang LIKE CONCAT('%',?,'%')
            OR nama_barang LIKE CONCAT('%',?,'%')
            OR kategori LIKE CONCAT('%',?,'%')";
  $bind = "sss";
  $params = [$q,$q,$q];
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($bind) mysqli_stmt_bind_param($stmt, $bind, ...$params);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Barang</title>
  <style>
    body{font-family:Arial, sans-serif; background:#f6f7fb; margin:30px;}
    .wrap{max-width:960px;margin:0 auto}
    h2{margin:.2rem 0}
    .toolbar{display:flex; gap:10px; align-items:center; justify-content:space-between}
    input[type=text]{padding:8px 10px; border:1px solid #ddd; border-radius:8px}
    button,.btn{padding:8px 12px; border:0; border-radius:8px; cursor:pointer; background:#2563eb; color:#fff}
    .btn.gray{background:#e5e7eb;color:#111}
    table{width:100%; border-collapse:collapse; margin-top:12px; background:#fff; border-radius:10px; overflow:hidden}
    th,td{padding:10px 8px; border-bottom:1px solid #eee; text-align:left; font-size:14px}
    th{font-size:12px; text-transform:uppercase; color:#666}
    .aksi a,.aksi form{display:inline-block}
    .aksi button{background:#dc2626}
    .badge{display:inline-block; padding:2px 8px; border-radius:999px; background:#eef2ff; border:1px solid #e0e7ff}
  </style>
</head>
<body>
<div class="wrap">
  <div class="toolbar">
    <h2>Data Barang</h2>
    <div>
      <form method="get" style="display:inline-flex; gap:8px">
        <input type="text" name="q" value="<?=htmlspecialchars($q)?>" placeholder="Cari Kode/Nama/Kategori">
        <button class="btn gray" type="submit">Cari</button>
        <?php if ($q): ?><a class="btn gray" href="select.php">Reset</a><?php endif; ?>
      </form>
      <a class="btn" href="insert.php">+ Tambah Barang</a>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:60px">ID</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Kategori</th>
        <th>Dibuat</th>
        <th style="width:160px">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($res && mysqli_num_rows($res)>0): ?>
        <?php while($r = mysqli_fetch_assoc($res)): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><span class="badge"><?= htmlspecialchars($r['kode_barang']) ?></span></td>
            <td><?= htmlspecialchars($r['nama_barang']) ?></td>
            <td>Rp <?= number_format((float)$r['harga'],2,',','.') ?></td>
            <td><?= (int)$r['stok'] ?></td>
            <td><?= htmlspecialchars($r['kategori']) ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
            <td class="aksi">
              <a class="btn gray" href="update.php?id=<?= (int)$r['id'] ?>">Edit</a>
              <form action="delete.php" method="post" onsubmit="return confirm('Hapus barang ini?')">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button type="submit">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="8">Belum ada data.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
