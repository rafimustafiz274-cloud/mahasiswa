<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Tambah Data Prodi</h3>

<form method="POST">

    <div class="mb-3">
        <label>Nama Prodi</label>
        <input type="text" name="nama_prodi" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Pilih Kampus</label>
        <select name="id_kampus" class="form-control" required>
            <option value="">-- Pilih Kampus --</option>
            <?php
            $kampus = mysqli_query($koneksi, "SELECT * FROM kampus");
            while ($k = mysqli_fetch_assoc($kampus)) {
                echo "<option value='$k[id_kampus]'>$k[nama_kampus]</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_prodi'];
    $kampus = $_POST['id_kampus'];

    mysqli_query($koneksi, "INSERT INTO prodi (nama_prodi, id_kampus)
                            VALUES ('$nama', '$kampus')");

    echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";
}
?>

</body>
</html>
