<?php

session_start();

if(!isset($_SESSION['login'])){
header("Location:login.php");
exit;
}

include 'koneksi.php';

$total = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM mahasiswa")
);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard SIAKAD</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f1f5f9;
    font-family:'Segoe UI',sans-serif;
}

/* TOPBAR */
.topbar{
    height:60px;
    background:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 25px;
    position:fixed;
    top:0;
    left:260px;
    right:0;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
    z-index:1000;
}

.topbar h5{
    margin:0;
    font-weight:700;
    color:#0f172a;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    padding:25px;
    color:white;
}

.sidebar h3{
    font-weight:bold;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    padding:12px 15px;
    color:white;
    text-decoration:none;
    border-radius:12px;
    margin-bottom:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.12);
    transform:translateX(6px);
}

/* ACTIVE MENU */
.sidebar a.active{
    background:#2563eb;
}

/* MAIN */
.main{
    margin-left:280px;
    padding:90px 30px 30px 30px;
}

/* TITLE */
.title{
    font-weight:800;
    margin-bottom:25px;
    color:#0f172a;
}

/* CARD STYLE BARU */
.card{
    border:none;
    border-radius:18px;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:.3s;
    overflow:hidden;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

.card-body{
    position:relative;
    padding:25px;
}

/* TEXT */
.card h6{
    color:#64748b;
    font-weight:600;
}

.card h1{
    font-weight:800;
    color:#0f172a;
}

/* ICON */
.icon{
    font-size:55px;
    opacity:0.15;
    position:absolute;
    right:15px;
    bottom:10px;
}

/* GRADIENT TOP BORDER STYLE */
.card-total{
    border-left:6px solid #2563eb;
}

.card-status{
    border-left:6px solid #10b981;
}

.card-year{
    border-left:6px solid #f59e0b;
}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h3>🎓 SIAKAD</h3>

<a class="active" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="daftar.php"><i class="bi bi-table"></i> Data Mahasiswa</a>

<a href="tambah.php"><i class="bi bi-person-plus"></i> Tambah Data</a>

<a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<!-- TOPBAR -->
<div class="topbar">

<h5>Dashboard Sistem Akademik</h5>

<div>
<i class="bi bi-person-circle"></i> Admin
</div>

</div>

<!-- MAIN -->
<div class="main">

<h2 class="title">Dashboard</h2>

<div class="row g-4">

<!-- TOTAL -->
<div class="col-md-4">

<div class="card card-total">

<div class="card-body">

<h6>Total Mahasiswa</h6>
<h1><?= $total ?></h1>

<i class="bi bi-people icon"></i>

</div>

</div>

</div>

<!-- STATUS -->
<div class="col-md-4">

<div class="card card-status">

<div class="card-body">

<h6>Status Sistem</h6>
<h1>Aktif</h1>

<i class="bi bi-check-circle icon"></i>

</div>

</div>

</div>

<!-- TAHUN -->
<div class="col-md-4">

<div class="card card-year">

<div class="card-body">

<h6>Tahun Akademik</h6>
<h1>2026</h1>

<i class="bi bi-calendar icon"></i>

</div>

</div>

</div>

</div>

</div>

</body>
</html>