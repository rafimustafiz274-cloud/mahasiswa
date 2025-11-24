<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Data Mahasiswa</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Mahasiswa</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Kampus</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $data = mysqli_query($koneksi,
            "SELECT mahasiswa.*, prodi.nama_prodi, kampus.nama_kampus
             FROM mahasiswa
             JOIN prodi ON mahasiswa.id_prodi = prodi.id_prodi
             JOIN kampus ON prodi.id_kampus = kampus.id_kampus"
        );
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nim']; ?></td>
            <td><?= $d['nama_mhs']; ?></td>
            <td><?= $d['nama_prodi']; ?></td>
            <td><?= $d['nama_kampus']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id_mhs']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $d['id_mhs']; ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
