<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin • Quick Count</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

body{
    background:#f4f6f9;
    display:flex;
    min-height:100vh;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-bottom:30px;
    font-size:20px;
    text-align:center;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:10px;
    transition:.2s;
}

.menu a:hover{
    background:rgba(255,255,255,.15);
}

/* ===== MAIN ===== */
.main{
    flex:1;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.card{
    background:white;
    border-radius:14px;
    padding:20px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

/* statistik */
.stat{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.box{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    padding:20px;
    border-radius:12px;
    text-align:center;
}

.box h3{font-size:28px}
.box span{opacity:.9}

/* tabel */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #eee;
}

th{
    background:#f1f3f6;
    text-align:left;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>⚙ Admin Panel</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="slider.php">🖼 Kelola Slider</a>
        <a href="user.php">👤 Kelola User</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h1>Dashboard Admin</h1>
        <span>Selamat datang, <?php echo $_SESSION['nama']; ?></span>
    </div>

    <?php
    $totalSuara = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT SUM(jumlah) as total FROM suara"))['total'];
    $totalUser = mysqli_num_rows(mysqli_query($koneksi,"SELECT id FROM users"));
    $totalKandidat = mysqli_num_rows(mysqli_query($koneksi,"SELECT id FROM kandidat"));
    ?>

    <!-- STATISTIK -->
    <div class="stat">
        <div class="box">
            <h3><?php echo $totalSuara ?: 0; ?></h3>
            <span>Total Suara</span>
        </div>

        <div class="box">
            <h3><?php echo $totalUser; ?></h3>
            <span>Total User</span>
        </div>

        <div class="box">
            <h3><?php echo $totalKandidat; ?></h3>
            <span>Total Kandidat</span>
        </div>
    </div>

    <!-- HASIL PEROLEHAN -->
    <div class="card">
        <h3>Perolehan Suara Kandidat</h3>
        <br>
        <table>
            <tr>
                <th>Kandidat</th>
                <th>Total Suara</th>
            </tr>

            <?php
            $q = mysqli_query($koneksi,"
            SELECT kandidat.nama_kandidat, SUM(suara.jumlah) as total
            FROM suara
            JOIN kandidat ON suara.id_kandidat=kandidat.id
            GROUP BY kandidat.id
            ");

            while($d=mysqli_fetch_array($q)){
            ?>
            <tr>
                <td><?php echo $d['nama_kandidat']; ?></td>
                <td><?php echo $d['total']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
