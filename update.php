<?php 
include "connection.php";

$id = $_POST["id"];
$kode_buku = $_POST["kode-buku"];
$judul = $_POST["judul"];
$penulis = $_POST["penulis"];
$tahun_terbit = $_POST["tahun-terbit"];

if (!$id || $kode_buku === "" || $judul === "" || $penulis === "" || $tahun_terbit === "" || $tahun_terbit < 1500) {
    die("Semua kolom wajib diisi dengan benar!");
}

$sql = "UPDATE tbl_buku SET kode_buku = ?, judul = ?, penulis = ?, tahun_terbit = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sssii", $kode_buku, $judul, $penulis, $tahun_terbit, $id);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>