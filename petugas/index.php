<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="petugas"){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

body{
    background:#f4f6f9;
    display:flex;
    min-height:100vh;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:linear-gradient(180deg,#8b0000,#c0392b);
    color:white;
    padding:20px;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
    transition:.2s;
}

.menu a:hover{
    background:rgba(255,255,255,.15);
}

/* MAIN */
.main{
    flex:1;
    padding:30px;
}

.header{
    margin-bottom:25px;
}

.header h1{
    color:#333;
}

.card-container{
    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    width:260px;
    text-align:center;
    transition:.2s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card h3{
    margin-bottom:10px;
    color:#8b0000;
}

.card a{
    text-decoration:none;
    display:inline-block;
    margin-top:10px;
    padding:10px 18px;
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    border-radius:8px;
    color:black;
    font-weight:600;
}

/* USER INFO */
.user-box{
    background:white;
    padding:15px 20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    margin-bottom:25px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🗳️ Petugas</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="input_suara.php">📝 Input Suara</a>
        <a href="lihat_suara.php">📊 Lihat Data</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h1>Dashboard Petugas</h1>
        <p>Selamat datang, <b><?= $_SESSION['nama'] ?? 'Petugas'; ?></b></p>
    </div>

    <div class="user-box">
        Anda login sebagai <b>Petugas Input Suara</b>.  
        Silakan kelola data suara secara real-time.
    </div>

    <div class="card-container">

        <div class="card">
            <h3>📝 Input Suara</h3>
            <p>Masukkan hasil perolehan suara dari TPS.</p>
            <a href="input_suara.php">Buka</a>
        </div>

        <div class="card">
            <h3>📊 Data Suara</h3>
            <p>Lihat dan verifikasi data suara yang telah diinput.</p>
            <a href="lihat_suara.php">Lihat</a>
        </div>

    </div>

</div>

</body>
</html>
