<?php

include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM mahasiswa");
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM mahasiswa"));

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Data Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>

body{
background:#f8fafc;
}

.navbar{
background:linear-gradient(90deg,#4f46e5,#6366f1);
}

.card{
border:none;
border-radius:20px;
}

.card-stat{
background:linear-gradient(135deg,#4f46e5,#6366f1);
color:white;
}

.table{
vertical-align:middle;
}

.table thead{
background:#4f46e5;
color:white;
}

.btn-primary{
background:#4f46e5;
border:none;
}

.btn-primary:hover{
background:#4338ca;
}

.badge-prodi{
background:#e0e7ff;
color:#4338ca;
padding:8px 12px;
border-radius:20px;
font-weight:600;
}

.dataTables_wrapper .dataTables_filter input{
border-radius:10px;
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

<a href="tambah.php" class="btn btn-success btn-sm">
Tambah Data
</a>

<a href="logout.php" class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="row mb-4">

<div class="col-md-4">

<div class="card card-stat shadow">

<div class="card-body">

<p class="mb-1">
Total Mahasiswa
</p>

<h1>
<?= $total ?>
</h1>

</div>

</div>

</div>

<div class="col-md-8">

<div class="card shadow">

<div class="card-body">

<h4 class="fw-bold mb-1">
Data Mahasiswa
</h4>

<p class="text-muted mb-0">
Kelola data mahasiswa secara cepat dan mudah
</p>

</div>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">

<h4 class="fw-bold">
Daftar Mahasiswa
</h4>

<a href="tambah.php" class="btn btn-primary">

<i class="bi bi-plus-circle"></i>

Tambah Mahasiswa

</a>

</div>

<table
id="mahasiswa"
class="table table-hover">

<thead>

<tr>

<th>No</th>
<th>NIM</th>
<th>Nama Mahasiswa</th>
<th>Prodi</th>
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

<div>

<strong>
<?= $row['nama'] ?>
</strong>

<br>

<small class="text-muted">
<?= $row['alamat'] ?>
</small>

</div>

</td>

<td>

<span class="badge-prodi">

<?= $row['prodi'] ?>

</span>

</td>

<td>

<?= $row['angkatan'] ?>

</td>

<td>

<a
href="edit.php?id=<?= $row['id'] ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>

</a>

<a
href="hapus.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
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