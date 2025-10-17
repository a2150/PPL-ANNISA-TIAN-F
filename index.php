<?php
include 'api/client.php';
$data = getData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>REST Client - Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">REST Client - Data Mahasiswa</a>
    </div>
</nav>
<div class="container mt-4">
    <h2 class="text-center mb-4">Daftar Mahasiswa</h2>
    <a href="add.php" class="btn btn-primary mb-3">+ Tambah Data</a>
    <table class="table table-bordered table-striped text-center">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($data): ?>
                <?php $no=1; foreach ($data as $mhs): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $mhs['nama'] ?></td>
                        <td><?= $mhs['nim'] ?></td>
                        <td><?= $mhs['prodi'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $mhs['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $mhs['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">Belum ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
