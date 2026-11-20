<?php 
include "connection.php";

$id = htmlspecialchars($_GET["id"]);
$sqlSelect = "SELECT * FROM tbl_buku WHERE id = $id";
$resultSelect = mysqli_query($conn, $sqlSelect);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tambah.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <title>Edit Buku</title>
</head>
<body>
    <div class="container">
        <div class="wrapper">
            <section class="back">
                <a href="index.php">
                    <i data-feather="arrow-left" class="icon-back"></i>
                    Back to home
                </a>
            </section>

            <header class="header">
                <h1>Edit Data Buku</h1>
                <p>Perbarui Informasi Buku</p>
            </header>

            <section class="form">
                <?php 
                
                if (mysqli_num_rows($resultSelect) > 0) {
                    while ($row = mysqli_fetch_assoc($resultSelect)) {
                    ?>
                    <form action="update.php" method="POST">
                        <input type="hidden" name="id" value="<?= $row["id"] ?>">

                        <label for="kode-buku">Kode Buku</label>
                        <input type="text" id="kode-buku" name="kode-buku" placeholder="B2" value="<?= $row['kode_buku'] ?>" required>

                        <label for="judul">Judul</label>
                        <input type="text" id="judul" name="judul"  placeholder="Komik Naruto" value="<?= $row['judul'] ?>" required>

                        <label for="penulis">Penulis</label>
                        <input type="text" id="penulis" name="penulis" placeholder="Nakama yb" value="<?= $row['penulis'] ?>"  required>

                        <label for="tahun-terbit">Tahun Terbit</label>
                        <input type="number" id="tahun-terbit" name="tahun-terbit"  placeholder="2025" value="<?= $row['tahun_terbit'] ?>"  required>

                        <button type="submit">Simpan Buku</button>
                    </form>
                    <?php
                    }
                }
                ?>
                
            </section>
        </div>
    </div>

    

    <script>
        feather.replace();
    </script>
</body>
</html>