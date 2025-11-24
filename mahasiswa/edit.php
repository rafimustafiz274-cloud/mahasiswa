<?php 
include "../config/koneksi.php";
$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id_mhs='$id'");
$d = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Edit Data Mahasiswa</h3>

<form method="POST">

    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control" value="<?= $d['nim']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Nama Mahasiswa</label>
        <input type="text" name="nama_mhs" class="form-control" value="<?= $d['nama_mhs']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"><?= $d['alamat']; ?></textarea>
    </div>

    <div class="mb-3">
        <label>Pilih Prodi</label>
        <select name="id_prodi" class="form-control" required>
            <?php
            $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
            while ($p = mysqli_fetch_assoc($prodi)) {
                $selected = ($p['id_prodi'] == $d['id_prodi']) ? "selected" : "";
                echo "<option value='$p[id_prodi]' $selected>$p[nama_prodi]</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

<?php
if (isset($_POST['update'])) {
    $nim  = $_POST['nim'];
    $nama = $_POST['nama_mhs'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['id_prodi'];

    mysqli_query($koneksi,
        "UPDATE mahasiswa SET 
            nim='$nim',
            nama_mhs='$nama',
            alamat='$alamat',
            id_prodi='$prodi'
         WHERE id_mhs='$id'"
    );

    echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
}
?>

</body>
</html>
