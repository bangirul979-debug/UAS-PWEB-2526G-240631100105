<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['hapus'])){

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

    header("Location: daftar.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Hapus Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.card-header{
    background:linear-gradient(135deg,#dc3545,#b91c1c);
    color:white;
    border-radius:20px 20px 0 0 !important;
}

.btn{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card">

<div class="card-header text-center p-3">

<h3 class="mb-0">
<i class="bi bi-trash-fill"></i>
Hapus Data Mahasiswa
</h3>

</div>

<div class="card-body text-center p-4">

<i class="bi bi-exclamation-triangle-fill text-danger display-1"></i>

<h4 class="mt-3">
Apakah Anda yakin?
</h4>

<p class="text-muted">
Data mahasiswa berikut akan dihapus secara permanen.
</p>

<div class="alert alert-light border">

<h5 class="mb-1"><?= $row['nama']; ?></h5>

<p class="mb-1">
<strong>NIM :</strong> <?= $row['nim']; ?>
</p>

<p class="mb-0">
<strong>Program Studi :</strong> <?= $row['prodi']; ?>
</p>

</div>

<form method="POST">

<a href="daftar.php" class="btn btn-secondary">
<i class="bi bi-arrow-left"></i>
Batal
</a>

<button type="submit" name="hapus" class="btn btn-danger">
<i class="bi bi-trash"></i>
Hapus Data
</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>