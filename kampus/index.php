<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Kampus</title>
    <link rel="stylesheet" href="../assets/bootstrap.min.css">
</head>
<body class="container py-4">

<h3>Data Kampus</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Kampus</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kampus</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM kampus");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_kampus']; ?></td>
            <td><?= $d['alamat']; ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id_kampus']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $d['id_kampus']; ?>" class="btn btn-danger btn-sm" 
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>
