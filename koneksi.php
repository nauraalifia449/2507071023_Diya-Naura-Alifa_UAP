<?php
const DB_HOST = "localhost";
const DB_USER = "root";
const DB_PASS = "";
const DB_NAME = "db_uap_simlab_naura";

$kategori_alat = ["Komputer", "Jaringan", "Proyektor", "Audio", "Multimeter", "Perangkat Lain"];

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Koneksi database gagal. Pastikan MySQL aktif dan database sudah diimpor.");
}
$conn->set_charset("utf8mb4");

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
function wajibLogin() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION["user_id"])) {
        header("Location: auth.php");
        exit;
    }
}
function nomorUrut() {
    static $nomor = 0;
    return ++$nomor;
}
?>