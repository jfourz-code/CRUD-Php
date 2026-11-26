<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tambah.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <title>Tambah Buku</title>
</head>
<body>
    <div class="container">
        <div class="wrapper">
            <section class="back">
                <a href="index.php">
                    <i data-feather="arrow-left" class="icon-back"></i>
                    Kembali
                </a>
            </section>

            <header class="header">
                <h1>Tambah Buku Baru</h1>
                <p>Masukkan detail data buku ke dalam sistem database perpustakaan</p>
            </header>

            <section class="form">
                <form action="simpan.php" method="POST">
                    <label for="kode-buku">Kode Buku</label>
                    <input type="text" id="kode-buku" name="kode-buku" placeholder="B001" required>

                    <label for="judul">Judul</label>
                    <input type="text" id="judul" name="judul"  placeholder="Laskar Pelangin" required>

                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" placeholder="Andrea Hirata" required>

                    <label for="tahun-terbit">Tahun Terbit</label>
                    <input type="number" id="tahun-terbit" name="tahun-terbit"  placeholder="2005" required>

                    <button type="submit">Simpan Buku</button>
                </form>
            </section>
        </div>
    </div>

    <script>
        feather.replace();
    </script>
</body>
</html>