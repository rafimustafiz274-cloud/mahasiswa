<?php 
include "../config/koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM prodi WHERE id_prodi='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Edit Data Prodi</h3>

<form method="POST">

    <div class="mb-3">
        <label>Nama Prodi</label>
        <input type="text" name="nama_prodi" value="<?= $d['nama_prodi']; ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Pilih Kampus</label>
        <select name="id_kampus" class="form-control" required>
            <?php
            $kampus = mysqli_query($koneksi, "SELECT * FROM kampus");
            while ($k = mysqli_fetch_assoc($kampus)) {
                $selected = ($k['id_kampus'] == $d['id_kampus']) ? "selected" : "";
                echo "<option value='$k[id_kampus]' $selected>$k[nama_kampus]</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama_prodi'];
    $kampus = $_POST['id_kampus'];

    mysqli_query($koneksi, "UPDATE prodi SET 
            nama_prodi='$nama',
            id_kampus='$kampus'
            WHERE id_prodi='$id'
        ");

    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
}
?>

</body>
</html>
