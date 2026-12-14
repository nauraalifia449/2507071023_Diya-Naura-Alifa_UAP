<?php
session_start();
require_once "koneksi.php";
if (!empty($_SESSION["user_id"])) { header("Location: dashboard.php"); exit; }
$mode = $_GET["mode"] ?? "login";
$pesan = "";
$ok = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (($_POST["aksi"] ?? "") === "register") {
        $nama = trim($_POST["nama"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $pesan = "Isi semua kolom dengan benar. Password minimal 6 karakter.";
            $mode = "register";
        } else {
            $cek = $conn->prepare("SELECT id FROM users WHERE nama=? OR email=?");
            $cek->bind_param("ss", $nama, $email); $cek->execute();
            if ($cek->get_result()->num_rows) {
                $pesan = "Nama atau email sudah digunakan."; $mode = "register";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users(nama,email,password) VALUES(?,?,?)");
                $stmt->bind_param("sss", $nama, $email, $hash);
                if ($stmt->execute()) { $pesan = "Registrasi berhasil. Silakan login."; $ok = true; $mode = "login"; }
                else { $pesan = "Registrasi gagal."; $mode = "register"; }
            }
        }
    } else {
        $nama = trim($_POST["nama"] ?? "");
        $password = $_POST["password"] ?? "";
        $stmt = $conn->prepare("SELECT id,nama,email,password FROM users WHERE nama=?");
        $stmt->bind_param("s", $nama); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"]; $_SESSION["nama"] = $user["nama"];
            header("Location: dashboard.php"); exit;
        }
        $pesan = "Nama pengguna atau password salah."; $mode = "login";
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login SIM-LAB</title><link rel="stylesheet" href="style.css"></head>
<body class="auth-page"><header class="top"><a class="brand" href="auth.php">SIM-LAB</a></header>
<main class="auth-card"><p class="eyebrow">SISTEM PEMINJAMAN INVENTARIS LABORATORIUM</p>
<h1><?= $mode === "register" ? "Registrasi Asisten" : "Selamat Datang" ?></h1>
<p class="muted"><?= $mode === "register" ? "Buat akun asisten laboratorium." : "Login untuk mengelola peminjaman inventaris." ?></p>
<?php if ($pesan): ?><p class="alert <?= $ok ? "success" : "" ?>"><?= e($pesan) ?></p><?php endif; ?>
<?php if ($mode === "register"): ?>
<form method="post"><input type="hidden" name="aksi" value="register"><label>Nama pengguna</label><input name="nama" maxlength="50" required><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" minlength="6" required><button class="btn">Daftar</button></form>
<p>Sudah punya akun? <a href="auth.php">Login</a></p>
<?php else: ?>
<form method="post"><input type="hidden" name="aksi" value="login"><label>Nama pengguna</label><input name="nama" required><label>Password</label><input type="password" name="password" required><button class="btn">Login</button></form>
<p>Belum punya akun? <a href="auth.php?mode=register">Registrasi</a></p>
<?php endif; ?></main><footer>SIM-LAB · Diya Naura Alifa · 2507071023</footer></body></html>