<?php

session_start();

if(!isset($_SESSION['login'])){
header("Location:login.php");
}

include 'koneksi.php';

$total=mysqli_num_rows(
mysqli_query($conn,
"SELECT * FROM mahasiswa")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
background:#f8fafc;
}

.sidebar{
width:250px;
height:100vh;
background:#111827;
position:fixed;
padding:25px;
}

.sidebar h3{
color:white;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:12px;
color:white;
text-decoration:none;
border-radius:10px;
margin-bottom:10px;
}

.sidebar a:hover{
background:#374151;
}

.main{
margin-left:270px;
padding:30px;
}

.card{
border:none;
border-radius:20px;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>SIAKAD</h3>

<a href="index.php">
🏠 Dashboard
</a>

<a href="daftar.php">
👨‍🎓 Data Mahasiswa
</a>

<a href="tambah.php">
➕ Tambah Data
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

<div class="main">

<h2 class="mb-4">
Dashboard
</h2>

<div class="row">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h6>Total Mahasiswa</h6>

<h1><?= $total ?></h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h6>Status Sistem</h6>

<h1>Aktif</h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h6>Tahun</h6>

<h1>2026</h1>

</div>

</div>

</div>

</div>

</div>

</body>
</html>