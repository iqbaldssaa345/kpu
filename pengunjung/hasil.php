<?php
include "../config/koneksi.php";

/* TOTAL SEMUA SUARA */
$totalAll = mysqli_fetch_assoc(mysqli_query($koneksi,"
SELECT SUM(jumlah) as total FROM suara
"))['total'] ?? 0;

/* DATA PEROLEHAN */
$q = mysqli_query($koneksi,"
SELECT kandidat.nama_kandidat, kandidat.nomor_urut,
SUM(suara.jumlah) as total
FROM suara
JOIN kandidat ON suara.id_kandidat=kandidat.id
GROUP BY kandidat.id
ORDER BY total DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Quick Count</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

body{
    background:#f4f6f9;
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#8b0000,#c0392b);
    color:white;
    padding:20px 30px;
}

.header h1{font-size:22px}

/* CONTAINER */
.container{
    width:95%;
    max-width:1100px;
    margin:30px auto;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #eee;
    text-align:left;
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

/* BADGE */
.rank{
    font-weight:bold;
    color:#8b0000;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-bottom:15px;
    padding:10px 16px;
    background:#8b0000;
    color:white;
    text-decoration:none;
    border-radius:8px;
}
</style>
</head>

<body>

<div class="header">
    <h1>📊 Hasil Quick Count Pilkada</h1>
</div>

<div class="container">

<a href="index.php" class="btn">⬅ Dashboard</a>

<div class="card">

<h2>Total Suara Masuk: <?= number_format($totalAll) ?></h2>
<br>

<table>
<tr>
<th>Ranking</th>
<th>Kandidat</th>
<th>Total Suara</th>
<th>Persentase</th>
</tr>

<?php 
$rank=1;
while($d=mysqli_fetch_assoc($q)){
    $persen = $totalAll>0 ? ($d['total']/$totalAll)*100 : 0;
?>
<tr>
<td class="rank">#<?= $rank++ ?></td>
<td><?= $d['nomor_urut'] ?> - <?= $d['nama_kandidat'] ?></td>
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

</div>

</div>

</body>
</html>