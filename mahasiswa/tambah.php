<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Tambah Data Mahasiswa</h3>

<form method="POST">

    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Mahasiswa</label>
        <input type="text" name="nama_mhs" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Pilih Prodi</label>
        <select name="id_prodi" class="form-control" required>
            <option value="">-- Pilih Prodi --</option>
            <?php
            $prodi = mysqli_query($koneksi, "SELECT * FROM prodi");
            while ($p = mysqli_fetch_assoc($prodi)) {
                echo "<option value='$p[id_prodi]'>$p[nama_prodi]</option>";
            }
            ?>
        </select>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

<?php
if (isset($_POST['simpan'])) {
    $nim   = $_POST['nim'];
    $nama  = $_POST['nama_mhs'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['id_prodi'];

    mysqli_query($koneksi,
        "INSERT INTO mahasiswa (nim, nama_mhs, alamat, id_prodi)
         VALUES ('$nim', '$nama', '$alamat', '$prodi')"
    );

    echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";
}
?>

</body>
</html>
