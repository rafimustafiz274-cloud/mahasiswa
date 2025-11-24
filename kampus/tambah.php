<?php include "../config/koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kampus</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Tambah Data Kampus</h3>

<form method="POST">
    <div class="mb-3">
        <label>Nama Kampus</label>
        <input type="text" name="nama_kampus" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "INSERT INTO kampus (nama_kampus, alamat) 
                            VALUES ('$nama', '$alamat')");
    echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";
}
?>

</body>
</html>
