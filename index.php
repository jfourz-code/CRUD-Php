<?php 
include "connection.php";

$sql = "SELECT * FROM tbl_buku ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css"> 
    <script src="https://unpkg.com/feather-icons"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <div class="container">
        <div class="wrapper">
        <header id="header">
            <h1>Pengelolaan Buku</h1>
            <p>Kelola Bukumu</p>
        </header>

        <section class="wrapper-info">
            <section id="total-buku">
                <p>Total Buku</p>
                <h1><?= mysqli_num_rows($result) ?></h1>
            </section>

            <section id="tambah-data">
                <a href="tambah.php">Tambah Buku +</a>
            </section>
        </section>

        <section id="list-buku">
            <table>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {                        
                        ?>
                        <tr>
                            <td><?=  $no++ ?></td>
                            <td><?=  htmlspecialchars($row["kode_buku"]) ?></td>
                            <td><?=  htmlspecialchars($row["judul"]) ?></td>
                            <td><?=  htmlspecialchars($row["penulis"]) ?></td>
                            <td><?=  htmlspecialchars($row["tahun_terbit"]) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row["id"]?>">
                                    <i data-feather="edit" class="icon-edit"></i>
                                </a>
                                <form action="hapus.php" method="POST" style="display: inline;" onsubmit="return confirm('Hapus Data?')">
                                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                    <button type="submit">
                                        <i data-feather="trash-2" class="icon-delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php 
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="6">Belum Ada Data Buku!</td>
                    </tr>
                <?php
                }
                ?>
            </table>
        </section>
        </div>
    </div>

    <script>
    feather.replace();
    </script>
</body>
</html>