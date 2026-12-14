<?php
session_start(); require_once "koneksi.php"; wajibLogin();
$id=filter_input(INPUT_GET,"id",FILTER_VALIDATE_INT);
if($id){$s=$conn->prepare("DELETE FROM peminjaman WHERE id=?");$s->bind_param("i",$id);$s->execute();}
header("Location:index.php?status=hapus");exit;
?>