<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    mysqli_query($conn,"
    UPDATE mahasiswa SET
    nim='$_POST[nim]',
    nama='$_POST[nama]',
    prodi='$_POST[prodi]',
    angkatan='$_POST[angkatan]',
    alamat='$_POST[alamat]'
    WHERE id='$id'
    ");

    header("Location: daftar.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:Segoe UI,sans-serif;
}

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.1);
}

.card-header{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    border-radius:20px 20px 0 0 !important;
    padding:20px;
}

.form-control{
    border-radius:10px;
}

textarea{
    resize:none;
}

.btn-primary{
    background:#2563eb;
    border:none;
}

.btn-primary:hover{
    background:#1d4ed8;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card">

<div class="card-header">

<h3 class="mb-0">
<i class="bi bi-pencil-square"></i>
Edit Data Mahasiswa
</h3>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="mb-3">

<label class="form-label">NIM</label>

<input
type="text"
name="nim"
class="form-control"
value="<?= $row['nim']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Nama Mahasiswa</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $row['nama']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Program Studi</label>

<input
type="text"
name="prodi"
class="form-control"
value="<?= $row['prodi']; ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">Angkatan</label>

<input
type="number"
name="angkatan"
class="form-control"
value="<?= $row['angkatan']; ?>"
required>

</div>

<div class="mb-4">

<label class="form-label">Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="4"
required><?= $row['alamat']; ?></textarea>

</div>

<div class="d-flex justify-content-between">

<a href="daftar.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Kembali

</a>

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="bi bi-check-circle"></i>
Update Data

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>