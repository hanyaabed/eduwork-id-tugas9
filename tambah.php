<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <h1 class="mb-4">Tambah Produk Baru</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nama      = $_POST['nama'];
            $kategori  = $_POST['kategori'];
            $harga     = $_POST['harga'];
            $deskripsi = $_POST['deskripsi'];

            // Upload gambar
            $gambar = "";
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
                $targetDir = "img/";
                $fileName  = time() . "_" . basename($_FILES["gambar"]["name"]);
                $targetFile = $targetDir . $fileName;

                if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
                    $gambar = $targetFile;
                }
            }

            $sql = "INSERT INTO produk (nama, kategori, harga, deskripsi, gambar) 
              VALUES ('$nama', '$kategori', '$harga', '$deskripsi', '$gambar')";

            if ($conn->query($sql) === TRUE) {
                echo "<div class='alert alert-success'>Produk berhasil ditambahkan!</div>";
            } else {
                echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
            }
        }
        ?>

        <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>