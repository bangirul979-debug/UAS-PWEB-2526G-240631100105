<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "silfi123"){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    }else{
        $error = "Username atau Password Salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - Sistem Pendataan Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

*{
    font-family: 'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    background: linear-gradient(
        135deg,
        #4f46e5,
        #7c3aed,
        #2563eb
    );
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-card{

    width:420px;

    background:rgba(255,255,255,0.15);

    backdrop-filter:blur(15px);

    border:1px solid rgba(255,255,255,0.2);

    border-radius:25px;

    padding:35px;

    box-shadow:
    0 20px 40px rgba(0,0,0,0.2);

    color:white;
}

.logo{

    width:90px;
    height:90px;

    margin:auto;

    border-radius:50%;

    background:white;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:40px;

    color:#4f46e5;
}

.form-control{

    border-radius:12px;
    padding:12px;
}

.btn-login{

    background:white;

    color:#4f46e5;

    font-weight:bold;

    border:none;

    border-radius:12px;

    padding:12px;
}

.btn-login:hover{

    background:#f3f4f6;

    color:#4f46e5;
}

.subtitle{
    opacity:.8;
}

</style>

</head>

<body>

<div class="login-card">

<div class="text-center mb-4">

<div class="logo">
<i class="bi bi-mortarboard-fill"></i>
</div>

<h2 class="mt-3">
SIAKAD
</h2>

<p class="subtitle">
Sistem Pendataan Mahasiswa
</p>

</div>

<?php if($error != ""){ ?>

<div class="alert alert-danger">
<?= $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Username
</label>

<input
type="text"
name="username"
class="form-control"
placeholder="Masukkan Username"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Masukkan Password"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>
Login

</button>

</form>

<div class="text-center mt-4">

<small>
Siti Lutfia Wardani
</small>

</div>

</div>

</body>
</html>