<?php

include 'koneksi.php';

$id=$_GET['id'];

$data=mysqli_query(
$conn,
"SELECT * FROM mahasiswa
WHERE id='$id'"
);

$row=mysqli_fetch_assoc($data);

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

header("Location:daftar.php");

}
?>

<form method="POST">

<input type="text"
name="nim"
value="<?= $row['nim']; ?>">

<input type="text"
name="nama"
value="<?= $row['nama']; ?>">

<input type="text"
name="prodi"
value="<?= $row['prodi']; ?>">

<input type="number"
name="angkatan"
value="<?= $row['angkatan']; ?>">

<textarea
name="alamat"><?= $row['alamat']; ?></textarea>

<button
name="update">
Update
</button>

</form>