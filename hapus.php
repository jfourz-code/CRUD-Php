<?php 
include "connection.php";

$id = $_POST["id"];

$sql = "DELETE FROM tbl_buku WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>