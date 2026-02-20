<?php
include "../config/koneksi.php";

/* TOTAL SUARA */
$totalAll = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT SUM(jumlah) as total FROM suara
"))['total'] ?? 0;

/* DATA KANDIDAT */
$q = mysqli_query($koneksi,"
SELECT kandidat.id, kandidat.nama_kandidat, kandidat.nomor_urut,
IFNULL(SUM(suara.jumlah),0) as total
FROM kandidat
LEFT JOIN suara ON suara.id_kandidat=kandidat.id
GROUP BY kandidat.id
ORDER BY kandidat.nomor_urut ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Hasil Quick Count</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

/* LAYOUT */
body{
    background:#f4f6f9;
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:linear-gradient(180deg,#8b0000,#c0392b);
    color:white;
    padding:20px;
    min-height:100vh;
}

.sidebar h2{
    text-align:center;
    margin-bottom:25px;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
}

.menu a:hover{
    background:rgba(255,255,255,.15);
}

/* MAIN */
.main{
    flex:1;
    padding:30px;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    margin-bottom:20px;
}

/* TITLE */
h1{
    margin-bottom:20px;
    color:#8b0000;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #eee;
}

th{
    background:#fafafa;
}

/* PROGRESS */
.progress{
    background:#eee;
    border-radius:8px;
    height:10px;
    overflow:hidden;
}

.bar{
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    height:100%;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 18px;
    background:#8b0000;
    color:white;
    text-decoration:none;
    border-radius:8px;
}
.btn:hover{opacity:.9}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🗳️ QUICK COUNT</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="hasil.php">📊 Hasil Detail</a>
             <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">

<h1>Dashboard Hasil Sementara</h1>

<div class="card">
    <h2>Total Suara Masuk</h2>
    <h1><?= number_format($totalAll) ?></h1>
</div>

<div class="card">
    <h2>Perolehan Suara Kandidat</h2>

    <table>
        <tr>
            <th>No Urut</th>
            <th>Nama Kandidat</th>
            <th>Total Suara</th>
            <th>Persentase</th>
        </tr>

        <?php while($d=mysqli_fetch_assoc($q)){
            $persen = $totalAll>0 ? ($d['total']/$totalAll)*100 : 0;
        ?>
        <tr>
            <td><?= $d['nomor_urut'] ?></td>
            <td><?= $d['nama_kandidat'] ?></td>
            <td><?= number_format($d['total']) ?></td>
            <td>
                <?= number_format($persen,2) ?>%
                <div class="progress">
                    <div class="bar" style="width:<?= $persen ?>%"></div>
                </div>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="hasil.php" class="btn">🔎 Lihat Detail Hasil</a>
</div>

</div>

</body>
</html>