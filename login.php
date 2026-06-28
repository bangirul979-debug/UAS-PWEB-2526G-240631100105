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

    if($username == "admin" && $password == "irul123"){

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
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login SIAKAD</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

body{
    margin:0;
    height:100vh;
    display:flex;
    font-family:'Segoe UI',sans-serif;
    background:#0f172a;
}

/* LEFT SIDE */
.left{
    flex:1;
    background:linear-gradient(135deg,#1d4ed8,#2563eb,#60a5fa);
    color:white;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:40px;
}

.left h1{
    font-size:42px;
    font-weight:800;
}

.left p{
    opacity:.9;
    margin-top:10px;
    text-align:center;
    max-width:300px;
}

.left i{
    font-size:80px;
    margin-bottom:20px;
    opacity:.9;
}

/* RIGHT SIDE */
.right{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#f1f5f9;
}

/* LOGIN CARD */
.login-box{
    width:380px;
    background:white;
    border-radius:20px;
    padding:35px;
    box-shadow:0 20px 40px rgba(0,0,0,0.1);
}

/* ICON */
.logo{
    width:70px;
    height:70px;
    background:#2563eb;
    color:white;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:35px;
    margin:auto;
    margin-bottom:15px;
}

/* INPUT */
.form-control{
    border-radius:12px;
    padding:12px;
}

.form-control:focus{
    border:2px solid #2563eb;
    box-shadow:none;
}

/* BUTTON */
.btn-login{
    background:#2563eb;
    color:white;
    font-weight:600;
    border:none;
    border-radius:12px;
    padding:12px;
    transition:.3s;
}

.btn-login:hover{
    background:#1d4ed8;
    transform:translateY(-2px);
}

/* ERROR */
.alert{
    border-radius:12px;
}

.subtitle{
    font-size:13px;
    color:#64748b;
}

</style>

</head>

<body>

<!-- LEFT -->
<div class="left">

<i class="bi bi-mortarboard-fill"></i>

<h1>SIAKAD</h1>

<p>Sistem Informasi Akademik Mahasiswa - Hoirul 4C</p>

</div>

<!-- RIGHT -->
<div class="right">

<div class="login-box">

<div class="text-center">

<div class="logo">
<i class="bi bi-person-lock"></i>
</div>

<h4 class="fw-bold">Login Admin</h4>

<p class="subtitle">Masukkan akun Anda</p>

</div>

<!-- ERROR -->
<?php if($error != ""){ ?>
<div class="alert alert-danger text-center mt-3">
<?= $error; ?>
</div>
<?php } ?>

<form method="POST" class="mt-3">

<div class="mb-3">

<label class="form-label">Username</label>

<input type="text" name="username" class="form-control" placeholder="admin" required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input type="password" name="password" class="form-control" placeholder="••••••••" required>

</div>

<button type="submit" name="login" class="btn btn-login w-100">

<i class="bi bi-box-arrow-in-right"></i>
Login

</button>

</form>

</div>

</div>

</body>
</html>