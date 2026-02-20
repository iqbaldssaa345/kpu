<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM slider WHERE id=$id"));

if(isset($_POST['update'])){
    $judul  = $_POST['judul'];
    $posisi = $_POST['posisi'];

    if(!empty($_FILES['gambar']['name'])){
        $file = $_FILES['gambar']['name'];
        $tmp  = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp,"../assets/img/slider/".$file);

        mysqli_query($koneksi,"UPDATE slider 
            SET judul='$judul', posisi='$posisi', gambar='$file'
            WHERE id=$id");
    }else{
        mysqli_query($koneksi,"UPDATE slider 
            SET judul='$judul', posisi='$posisi'
            WHERE id=$id");
    }

    header("Location: slider.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Slider</title>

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
    background:linear-gradient(180deg,#1e3c72,#2a5298);
    color:white;
    padding:20px;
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
    background:white;
    border-radius:14px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    max-width:600px;
}

h1{margin-bottom:20px}

/* FORM */
label{
    font-weight:600;
    display:block;
    margin-bottom:6px;
}

input,select{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-bottom:16px;
}

.preview{
    margin-bottom:15px;
}

.preview img{
    height:80px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,.2);
}

button{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
    transition:.2s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 14px rgba(0,0,0,.2);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>⚙ Admin Panel</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="slider.php">🖼 Slider</a>
        <a href="user.php">👤 User</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <h1>Edit Slider</h1>

    <div class="card">
        <form method="POST" enctype="multipart/form-data">

            <label>Judul Slider</label>
            <input type="text" name="judul" value="<?= $data['judul'] ?>" required>

            <label>Posisi Slider</label>
            <select name="posisi" required>
                <option value="atas" <?= $data['posisi']=='atas'?'selected':'' ?>>Slider Atas</option>
                <option value="bawah" <?= $data['posisi']=='bawah'?'selected':'' ?>>Slider Bawah</option>
            </select>

            <label>Preview Gambar Saat Ini</label>
            <div class="preview">
                <img src="../assets/img/slider/<?= $data['gambar'] ?>">
            </div>

            <label>Ganti Gambar (opsional)</label>
            <input type="file" name="gambar" accept="image/*">

            <button type="submit" name="update">💾 Update Slider</button>
        </form>
    </div>
</div>

</body>
</html>
