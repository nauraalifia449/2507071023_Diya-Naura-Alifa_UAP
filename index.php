<?php
session_start(); require_once "koneksi.php"; wajibLogin();
$cari=trim($_GET["cari"]??""); $kategori=trim($_GET["kategori"]??"");
$sql="SELECT * FROM peminjaman WHERE 1=1"; $types=""; $args=[];
if($cari!==""){ $sql.=" AND (kode_alat LIKE ? OR nama_alat LIKE ?)"; $like="%$cari%"; $types.="ss"; $args[]=$like; $args[]=$like; }
if($kategori!==""){ $sql.=" AND kategori=?"; $types.="s"; $args[]=$kategori; }
$sql.=" ORDER BY id DESC"; $stmt=$conn->prepare($sql); if($types!=="") $stmt->bind_param($types,...$args); $stmt->execute(); $result=$stmt->get_result();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Data Peminjaman SIM-LAB</title><link rel="stylesheet" href="style.css"><script src="assets/app.js" defer></script></head><body>
<header class="top"><a class="brand" href="dashboard.php">SIM-LAB</a><nav><a href="dashboard.php">Dashboard</a><a href="index.php">Data Peminjaman</a></nav><span><?= e($_SESSION["nama"]) ?> · <a href="logout.php">Logout</a></span></header>
<main class="container"><p class="eyebrow">DATABASE INVENTARIS</p><h1>Data Peminjaman</h1><p class="muted">Cari dan kelola catatan peminjaman alat laboratorium.</p>
<?php if(isset($_GET["status"])): ?><p class="alert success">Data berhasil diproses.</p><?php endif; ?>
<section class="panel"><form class="filters" method="get"><div><label>Cari kode atau nama alat</label><input name="cari" value="<?= e($cari) ?>" placeholder="Ketik kata kunci"></div><div><label>Kategori</label><select name="kategori"><option value="">Semua kategori</option><?php foreach($kategori_alat as $k): ?><option <?= $kategori===$k?"selected":"" ?> value="<?= e($k) ?>"><?= e($k) ?></option><?php endforeach; ?></select></div><button class="btn">Cari / Filter</button><a class="btn secondary" href="index.php">Reset</a></form>
<p><a class="btn" href="tambah.php">+ Tambah Data</a></p><div class="scroll"><table><thead><tr><th>No.</th><th>Kode</th><th>Nama Alat</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Kelengkapan</th><th>Tanggal</th><th>Jam</th><th>Aksi</th></tr></thead><tbody>
<?php if($result->num_rows): while($r=$result->fetch_assoc()): ?><tr><td><?= nomorUrut() ?></td><td><?= e($r["kode_alat"]) ?></td><td><?= e($r["nama_alat"]) ?></td><td><?= e($r["kategori"]) ?></td><td><?= (int)$r["jumlah"] ?></td><td><?= e($r["kondisi"]) ?></td><td><?= e($r["perlengkapan"]) ?></td><td><?= e($r["tanggal_pinjam"]) ?></td><td><?= e(substr($r["jam_pinjam"],0,5)) ?></td><td><a href="edit.php?id=<?= (int)$r["id"] ?>">Edit</a> · <a class="danger" href="hapus.php?id=<?= (int)$r["id"] ?>" data-confirm="Hapus data ini?">Hapus</a></td></tr><?php endwhile; else: ?><tr><td colspan="10">Belum ada data peminjaman.</td></tr><?php endif; ?>
</tbody></table></div></section></main><footer>SIM-LAB · Diya Naura Alifa · 2507071023</footer></body></html>