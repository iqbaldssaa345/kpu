<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="petugas"){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

/* =======================
   SIMPAN SUARA
======================= */
if(isset($_POST['simpan_suara'])){
    $id_kandidat = intval($_POST['kandidat']);
    $jumlah = intval($_POST['jumlah']);

    mysqli_query($koneksi,"INSERT INTO suara(id_kandidat,jumlah) VALUES('$id_kandidat','$jumlah')");
}

/* =======================
   TAMBAH KANDIDAT
======================= */
if(isset($_POST['tambah_kandidat'])){
    $nama  = $_POST['nama'];
    $nomor = intval($_POST['nomor']);
    $ket   = $_POST['keterangan'];

    mysqli_query($koneksi,"INSERT INTO kandidat(nama_kandidat,nomor_urut,keterangan)
    VALUES('$nama','$nomor','$ket')");
}

/* =======================
   UPDATE KANDIDAT
======================= */
if(isset($_POST['update_kandidat'])){
    $id    = intval($_POST['id']);
    $nama  = $_POST['nama'];
    $nomor = intval($_POST['nomor']);
    $ket   = $_POST['keterangan'];

    mysqli_query($koneksi,"UPDATE kandidat 
    SET nama_kandidat='$nama', nomor_urut='$nomor', keterangan='$ket'
    WHERE id=$id");
}

/* =======================
   HAPUS KANDIDAT
======================= */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi,"DELETE FROM kandidat WHERE id=$id");
}

/* MODE EDIT */
$editMode = false;
$dataEdit = null;
if(isset($_GET['edit'])){
    $editMode = true;
    $idEdit = intval($_GET['edit']);
    $dataEdit = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM kandidat WHERE id=$idEdit"));
}

/* AMBIL DATA TERURUT */
$kandidat = mysqli_query($koneksi,"SELECT * FROM kandidat ORDER BY nomor_urut ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Quick Count • Input Suara</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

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

.sidebar h2{text-align:center;margin-bottom:30px}
.menu a{
    display:block;color:white;text-decoration:none;
    padding:12px;border-radius:8px;margin-bottom:10px;
}
.menu a:hover{background:rgba(255,255,255,.15)}

/* MAIN */
.main{
    flex:1;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card{
    background:white;
    border-radius:14px;
    padding:25px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    margin-bottom:25px;
}

h1{color:#8b0000;margin-bottom:15px}
h3{margin-bottom:12px}

/* FORM */
input,select,textarea{
    width:100%;
    padding:11px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-bottom:12px;
}

button{
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    border:none;
    padding:11px 18px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:11px;
    border-bottom:1px solid #eee;
    text-align:left;
}

th{
    background:#fafafa;
}

.action a{
    text-decoration:none;
    font-weight:600;
    margin-right:8px;
}

.edit{color:#2980b9}
.hapus{color:#e74c3c}

/* badge */
.badge{
    background:#ffcc00;
    padding:3px 8px;
    border-radius:6px;
    font-size:12px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🗳️ PETUGAS</h2>
    <div class="menu">
        <a href="index.php">🏠 Dashboard</a>
        <a href="input_suara.php">📝 Input Suara</a>
        <a href="lihat_suara.php">📊 Data Suara</a>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>
</div>

<div class="main">

    <div class="header">
        <h1>Input Suara Quick Count</h1>
        <span class="badge">Realtime</span>
    </div>

    <!-- INPUT SUARA -->
    <div class="card">
        <h3>Input Perolehan Suara</h3>
        <form method="POST">
            <select name="kandidat" required>
                <option value="">-- Pilih Kandidat --</option>
                <?php
                $q = mysqli_query($koneksi,"SELECT * FROM kandidat ORDER BY nomor_urut ASC");
                while($d=mysqli_fetch_assoc($q)){
                    echo "<option value='$d[id]'>$d[nomor_urut] - $d[nama_kandidat]</option>";
                }
                ?>
            </select>

            <input type="number" name="jumlah" placeholder="Jumlah suara" required>

            <button name="simpan_suara">💾 Simpan Suara</button>
        </form>
    </div>

    <!-- FORM KANDIDAT -->
    <div class="card">
        <h3><?= $editMode ? "Edit Kandidat" : "Tambah Kandidat" ?></h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $editMode ? $dataEdit['id'] : '' ?>">

            <input type="text" name="nama" placeholder="Nama kandidat"
                   value="<?= $editMode ? $dataEdit['nama_kandidat'] : '' ?>" required>

            <input type="number" name="nomor" placeholder="Nomor urut"
                   value="<?= $editMode ? $dataEdit['nomor_urut'] : '' ?>" required>

            <textarea name="keterangan" placeholder="Keterangan"><?= $editMode ? $dataEdit['keterangan'] : '' ?></textarea>

            <?php if($editMode){ ?>
                <button name="update_kandidat">💾 Update</button>
            <?php }else{ ?>
                <button name="tambah_kandidat">➕ Tambah</button>
            <?php } ?>
        </form>
    </div>

    <!-- DATA KANDIDAT -->
    <div class="card">
        <h3>Data Kandidat</h3>

        <table>
            <tr>
                <th>Nomor</th>
                <th>Nama Kandidat</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>

            <?php while($k=mysqli_fetch_assoc($kandidat)){ ?>
            <tr>
                <td><strong><?= $k['nomor_urut'] ?></strong></td>
                <td><?= $k['nama_kandidat'] ?></td>
                <td><?= $k['keterangan'] ?></td>
                <td class="action">
                    <a class="edit" href="?edit=<?= $k['id'] ?>">Edit</a>
                    <a class="hapus" href="?hapus=<?= $k['id'] ?>" onclick="return confirm('Hapus kandidat?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
