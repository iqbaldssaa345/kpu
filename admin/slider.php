<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";

/* HAPUS */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi,"DELETE FROM slider WHERE id=$id");
    header("Location: slider.php");
}

/* UBAH STATUS */
if(isset($_GET['toggle'])){
    $id = intval($_GET['toggle']);
    $data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT status FROM slider WHERE id=$id"));
    $statusBaru = ($data['status']=='aktif') ? 'nonaktif' : 'aktif';
    mysqli_query($koneksi,"UPDATE slider SET status='$statusBaru' WHERE id=$id");
    header("Location: slider.php");
}

$dataSlider = mysqli_query($koneksi,"SELECT * FROM slider ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Slider</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}
body{background:#f4f6f9;display:flex;min-height:100vh}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;padding:20px;
}
.sidebar h2{text-align:center;margin-bottom:30px}
.menu a{
    display:block;color:white;text-decoration:none;
    padding:12px;border-radius:8px;margin-bottom:10px;
}
.menu a:hover{background:rgba(255,255,255,.15)}

/* MAIN */
.main{flex:1;padding:30px}
.card{
    background:white;border-radius:14px;padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    margin-bottom:25px;
}

/* TABLE */
table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#fafafa}

img{height:50px;border-radius:6px}

.btn{
    padding:6px 10px;border-radius:6px;
    text-decoration:none;font-size:13px;color:white;
}
.edit{background:#3498db}
.hapus{background:#e74c3c}
.status{background:#f39c12}
</style>
</head>
<body>

<div class="sidebar">
    <h2>⚙ Admin</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="slider.php">🖼 Slider</a>
        <a href="user.php">👤 User</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<div class="main">

<h1>Kelola Slider</h1>

<div class="card">
<form action="upload_slider.php" method="POST" enctype="multipart/form-data">
    <label>Judul</label>
    <input type="text" name="judul" required style="width:100%;padding:10px;margin-bottom:10px">

    <label>Posisi</label>
    <select name="posisi" required style="width:100%;padding:10px;margin-bottom:10px">
        <option value="atas">Atas</option>
        <option value="bawah">Bawah</option>
    </select>

    <label>Gambar</label>
    <input type="file" name="gambar" required style="margin-bottom:10px">

    <button style="padding:10px 18px;background:#667eea;color:white;border:none;border-radius:8px">
        💾 Simpan
    </button>
</form>
</div>

<div class="card">
<h3>Daftar Slider</h3>
<table>
<tr>
<th>No</th>
<th>Gambar</th>
<th>Judul</th>
<th>Posisi</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($s=mysqli_fetch_assoc($dataSlider)){ ?>
<tr>
<td><?= $no++ ?></td>
<td><img src="../assets/img/slider/<?= $s['gambar'] ?>"></td>
<td><?= $s['judul'] ?></td>
<td><?= ucfirst($s['posisi']) ?></td>
<td><?= $s['status'] ?></td>
<td>
<a class="btn status" href="?toggle=<?= $s['id'] ?>">Toggle</a>
<a class="btn edit" href="edit_slider.php?id=<?= $s['id'] ?>">Edit</a>
<a class="btn hapus" href="?hapus=<?= $s['id'] ?>" onclick="return confirm('Hapus slider?')">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</div>
</body>
</html>
