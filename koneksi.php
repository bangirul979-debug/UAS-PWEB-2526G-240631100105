<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_mahasiswa";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("
        <div style='
            font-family:Segoe UI;
            padding:20px;
            background:#fee2e2;
            color:#991b1b;
            border:1px solid #fca5a5;
            border-radius:10px;
            margin:20px;
        '>
            <h3>❌ Koneksi Database Gagal</h3>
            <p>Silakan cek kembali konfigurasi database Anda.</p>
        </div>
    ");
}

?>