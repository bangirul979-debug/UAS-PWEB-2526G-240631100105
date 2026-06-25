<?php

include 'koneksi.php';

if(isset($_POST['simpan'])){

mysqli_query($conn,"
INSERT INTO mahasiswa
(nim,nama,prodi,angkatan,alamat)

VALUES(

'$_POST[nim]',
'$_POST[nama]',
'$_POST[prodi]',
'$_POST[angkatan]',
'$_POST[alamat]'

)
");

header("Location:daftar.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Tambah Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:#f8fafc;
}

.navbar{
background:linear-gradient(90deg,#4f46e5,#6366f1);
}

.card{
border:none;
border-radius:25px;
overflow:hidden;
}

.card-header{
background:linear-gradient(90deg,#4f46e5,#6366f1);
padding:20px;
}

.form-control,
.form-select{
height:50px;
border-radius:12px;
}

textarea.form-control{
height:120px;
resize:none;
}

.btn-simpan{
background:#4f46e5;
border:none;
height:50px;
border-radius:12px;
font-weight:600;
}

.btn-simpan:hover{
background:#4338ca;
}

.label{
font-weight:600;
margin-bottom:8px;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand fw-bold">

🎓 Sistem Pendataan Mahasiswa

</a>

<div>

<a href="index.php" class="btn btn-light btn-sm">
Dashboard
</a>

<a href="daftar.php" class="btn btn-success btn-sm">
Data Mahasiswa
</a>

<a href="logout.php" class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card shadow-lg">

<div class="card-header text-white">

<h3 class="mb-0">

<i class="bi bi-person-plus-fill"></i>

Tambah Mahasiswa

</h3>

</div>

<div class="card-body p-4">

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="label">

NIM

</label>

<input
type="text"
name="nim"
class="form-control"
placeholder="Masukkan NIM"
required>

</div>

<div class="col-md-6 mb-3">

<label class="label">

Nama Mahasiswa

</label>

<input
type="text"
name="nama"
class="form-control"
placeholder="Masukkan Nama"
required>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="label">

Program Studi

</label>

<select
name="prodi"
class="form-select"
required>

<option value="">
-- Pilih Prodi --
</option>

<option>
Informatika
</option>

<option>
Sistem Informasi
</option>

<option>
Teknik Komputer
</option>

<option>
Teknologi Informasi
</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="label">

Angkatan

</label>

<input
type="number"
name="angkatan"
class="form-control"
placeholder="2025"
required>

</div>

</div>

<div class="mb-4">

<label class="label">

Alamat

</label>

<textarea
name="alamat"
class="form-control"
placeholder="Masukkan alamat mahasiswa"
required></textarea>

</div>

<div class="d-flex justify-content-between">

<a
href="daftar.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="simpan"
class="btn btn-simpan text-white">

<i class="bi bi-save"></i>

Simpan Data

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