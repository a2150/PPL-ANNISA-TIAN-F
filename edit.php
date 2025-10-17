<?php
include 'api/client.php';
$id = $_GET['id'];
$mhs = getDataById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nama' => $_POST['nama'],
        'nim' => $_POST['nim'],
        'prodi' => $_POST['prodi']
    ];
    updateData($id, $data);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">← Kembali</a>
    </div>
</nav>
<div class="container mt-4">
    <h2 class="text-center mb-4">Edit Data Mahasiswa</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= $mhs['nama'] ?>" required>
        </div>
        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="<?= $mhs['nim'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Prodi</label>
            <input type="text" name="prodi" class="form-control" value="<?= $mhs['prodi'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Update</button>
    </form>
</div>
</body>
</html>
