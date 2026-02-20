<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

/* ================= HAPUS ================= */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi,"DELETE FROM users WHERE id=$id");
    header("Location:user.php");
}

/* ================= TAMBAH ================= */
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    mysqli_query($koneksi,"INSERT INTO users(nama,username,password,role)
    VALUES('$nama','$username','$password','$role')");
    header("Location:user.php");
}

/* ================= UPDATE ================= */
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    if(!empty($_POST['password'])){
        $password = md5($_POST['password']);
        mysqli_query($koneksi,"UPDATE users SET 
        nama='$nama',username='$username',password='$password',role='$role' 
        WHERE id=$id");
    }else{
        mysqli_query($koneksi,"UPDATE users SET 
        nama='$nama',username='$username',role='$role'
        WHERE id=$id");
    }

    header("Location:user.php");
}

/* ================= EDIT DATA ================= */
$edit=null;
if(isset($_GET['edit'])){
    $id=intval($_GET['edit']);
    $edit=mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM users WHERE id=$id"));
}

$data=mysqli_query($koneksi,"SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola User</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

body{background:#f4f6f9;display:flex;min-height:100vh}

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
    margin-bottom:25px;
}

h1{margin-bottom:20px}

/* FORM */
label{font-weight:600;display:block;margin-bottom:6px}

input,select{
    width:100%;padding:12px;border:1px solid #ddd;
    border-radius:8px;margin-bottom:14px;
}

button{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;border:none;padding:12px 20px;
    border-radius:8px;cursor:pointer;transition:.2s;
}
button:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(0,0,0,.2)}

/* TABLE */
table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#f1f4f9}
.badge{padding:4px 10px;border-radius:6px;color:white;font-size:12px}
.admin{background:#e74c3c}
.petugas{background:#f39c12}
.pengunjung{background:#7f8c8d}

.action a{
    text-decoration:none;padding:6px 10px;border-radius:6px;
    margin-right:5px;font-size:13px;color:white
}
.edit{background:#3498db}
.hapus{background:#e74c3c}
</style>
</head>

<body>

<div class="sidebar">
    <h2>⚙ Admin Panel</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="slider.php">🖼 Slider</a>
        <a href="user.php">👤 User</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<div class="main">

<h1>Kelola User Sistem</h1>

<!-- FORM -->
<div class="card">
<form method="POST">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<label>Nama</label>
<input type="text" name="nama" required value="<?= $edit['nama'] ?? '' ?>">

<label>Username</label>
<input type="text" name="username" required value="<?= $edit['username'] ?? '' ?>">

<label>Password <?= $edit?'(kosongkan jika tidak diubah)':'' ?></label>
<input type="password" name="password">

<label>Role</label>
<select name="role">
<option value="admin" <?= ($edit['role']??'')=='admin'?'selected':'' ?>>Admin</option>
<option value="petugas" <?= ($edit['role']??'')=='petugas'?'selected':'' ?>>Petugas</option>
<option value="pengunjung" <?= ($edit['role']??'')=='pengunjung'?'selected':'' ?>>Pengunjung</option>
</select>

<?php if($edit): ?>
<button name="update">Update User</button>
<a href="user.php" style="margin-left:10px;color:#555">Batal</a>
<?php else: ?>
<button name="tambah">Tambah User</button>
<?php endif; ?>

</form>
</div>

<!-- TABLE -->
<div class="card">
<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $row['nama'] ?></td>
<td><?= $row['username'] ?></td>
<td>
<span class="badge <?= $row['role'] ?>">
<?= strtoupper($row['role']) ?>
</span>
</td>
<td class="action">
<a class="edit" href="user.php?edit=<?= $row['id'] ?>">Edit</a>
<a class="hapus" href="user.php?hapus=<?= $row['id'] ?>"
onclick="return confirm('Yakin hapus user?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>
</body>
</html>
