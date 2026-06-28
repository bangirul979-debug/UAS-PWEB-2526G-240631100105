<?php
include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
$total = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa"));
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

/* Sidebar */
.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100vh;
    background:#1e3a8a;
    color:white;
    padding:25px;
}

.sidebar h3{
    margin-bottom:40px;
    font-weight:bold;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 15px;
    border-radius:10px;
    margin-bottom:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.2);
}

/* Content */
.content{
    margin-left:270px;
    padding:30px;
}

/* Card */
.card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.card-stat{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
}

/* Table */
.table{
    vertical-align:middle;
}

.table thead{
    background:#2563eb;
    color:white;
}

.table thead th{
    color:white;
}

/* Badge */
.badge-prodi{
    background:#dbeafe;
    color:#1d4ed8;
    padding:7px 15px;
    border-radius:20px;
    font-weight:bold;
}

/* Button */
.btn-primary{
    background:#2563eb;
    border:none;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.btn-warning{
    color:white;
}

.dataTables_wrapper .dataTables_filter input{
    border-radius:10px;
}

</style>

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

<h3>🎓 SI Mahasiswa</h3>

<a href="index.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="daftar.php">
<i class="bi bi-table"></i>
Data Mahasiswa
</a>

<a href="tambah.php">
<i class="bi bi-person-plus"></i>
Tambah Mahasiswa
</a>

<a href="logout.php">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<!-- Content -->

<div class="content">

<div class="row mb-4">

<div class="col-md-4">

<div class="card card-stat">

<div class="card-body">

<h6>Total Mahasiswa</h6>

<h1><?= $total ?></h1>

</div>

</div>

</div>

<div class="col-md-8">

<div class="card">

<div class="card-body">

<h3 class="fw-bold">
Data Mahasiswa
</h3>

<p class="text-muted mb-0">
Sistem Informasi Pendataan Mahasiswa
</p>

</div>

</div>

</div>

</div>

<!-- Table -->

<div class="card">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">

<h4 class="fw-bold mb-0">
Daftar Mahasiswa
</h4>

<a href="tambah.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Tambah Mahasiswa

</a>

</div>

<table id="mahasiswa" class="table table-hover">

<thead>

<tr>

<th>No</th>
<th>NIM</th>
<th>Nama Mahasiswa</th>
<th>Program Studi</th>
<th>Angkatan</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;

while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nim'] ?></td>

<td>

<strong><?= $row['nama'] ?></strong>

<br>

<small class="text-muted">
<?= $row['alamat'] ?>
</small>

</td>

<td>

<span class="badge-prodi">

<?= $row['prodi'] ?>

</span>

</td>

<td><?= $row['angkatan'] ?></td>

<td>

<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm rounded-circle">

<i class="bi bi-pencil"></i>

</a>

<a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm rounded-circle"
onclick="return confirm('Yakin ingin menghapus data?')">

<i class="bi bi-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

$('#mahasiswa').DataTable({

pageLength:5,

language:{

search:"🔍 Cari : ",

lengthMenu:"Tampilkan _MENU_ data",

info:"Menampilkan _START_ sampai _END_ dari _TOTAL_ data",

paginate:{
previous:"←",
next:"→"
}

}

});

});

</script>

</body>
</html>