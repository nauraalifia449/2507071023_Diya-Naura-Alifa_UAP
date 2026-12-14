<?php
session_start(); require_once "koneksi.php"; wajibLogin(); $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
$kode=trim($_POST["kode_alat"]??""); $nama=trim($_POST["nama_alat"]??""); $kat=$_POST["kategori"]??""; $jumlah=(int)($_POST["jumlah"]??0); $kondisi=$_POST["kondisi"]??""; $per=implode(", ",$_POST["perlengkapan"]??[]); $tgl=$_POST["tanggal_pinjam"]??""; $jam=$_POST["jam_pinjam"]??"";
if(!$kode||!$nama||!in_array($kat,$kategori_alat,true)||$jumlah<1||!in_array($kondisi,["Baik","Perlu Kalibrasi"],true)||!$tgl||!$jam){$error="Periksa kembali semua isian."; }
else{$s=$conn->prepare("INSERT INTO peminjaman(kode_alat,nama_alat,kategori,jumlah,kondisi,perlengkapan,tanggal_pinjam,jam_pinjam) VALUES(?,?,?,?,?,?,?,?)");$s->bind_param("sssissss",$kode,$nama,$kat,$jumlah,$kondisi,$per,$tgl,$jam);if($s->execute()){header("Location: index.php?status=tambah");exit;} $error="Gagal menyimpan data.";}
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Data SIM-LAB</title><link rel="stylesheet" href="style.css"></head><body><header class="top"><a class="brand" href="dashboard.php">SIM-LAB</a><nav><a href="dashboard.php">Dashboard</a><a href="index.php">Data Peminjaman</a></nav><a href="logout.php">Logout</a></header><main class="container narrow"><h1>Tambah Peminjaman</h1><section class="panel"><?php if($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?><form method="post" class="form-grid">
<div><label>Kode alat</label><input name="kode_alat" list="kode" required><datalist id="kode"><option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03"></datalist></div>
<div><label>Nama alat</label><input name="nama_alat" required></div><div><label>Kategori</label><select name="kategori" required><option value="">Pilih</option><?php foreach($kategori_alat as $k): ?><option><?= e($k) ?></option><?php endforeach; ?></select></div>
<div><label>Jumlah unit</label><input type="number" min="1" name="jumlah" required></div>
<div class="wide"><label>Kondisi</label><label class="inline"><input type="radio" name="kondisi" value="Baik" required> Baik</label><label class="inline"><input type="radio" name="kondisi" value="Perlu Kalibrasi"> Perlu Kalibrasi</label></div>
<div class="wide"><label>Kelengkapan</label><?php foreach(["Kabel Power","Tas/Case","Manual Book"] as $p): ?><label class="inline"><input type="checkbox" name="perlengkapan[]" value="<?= e($p) ?>"> <?= e($p) ?></label><?php endforeach; ?></div>
<div><label>Tanggal pinjam</label><input type="date" name="tanggal_pinjam" required></div><div><label>Jam pinjam</label><input type="time" name="jam_pinjam" required></div>
<div class="wide actions"><a class="btn secondary" href="index.php">Batal</a><button class="btn">Simpan</button></div></form></section></main><footer>SIM-LAB</footer></body></html>