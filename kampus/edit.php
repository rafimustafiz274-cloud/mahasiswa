<?php 
include "../config/koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kampus WHERE id_kampus='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kampus</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Edit Kampus</h3>

<form method="POST">
    <div class="mb-3">
        <label>Nama Kampus</label>
        <input type="text" name="nama_kampus" class="form-control" value="<?= $d['nama_kampus']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= $d['alamat']; ?></textarea>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($koneksi, "UPDATE kampus SET 
        nama_kampus='$nama', 
        alamat='$alamat'
        WHERE id_kampus='$id'
    ");

    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
}
?>

</body>
</html>
