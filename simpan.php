<?php 
include "connection.php";


$kode_buku = $_POST["kode-buku"];
$judul = $_POST["judul"];
$penulis = $_POST["penulis"];
$tahun_terbit = $_POST["tahun-terbit"];

if ($kode_buku === "" || $judul === "" || $penulis === "" || $tahun_terbit === "" || $tahun_terbit < 1500) {
    die("Semua kolom wajib diisi dengan benar!");
}

$sql = "INSERT INTO tbl_buku (kode_buku, judul, penulis, tahun_terbit) VALUES (?,?,?,?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "sssi", $kode_buku, $judul, $penulis, $tahun_terbit);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>