<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="petugas"){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

/* =========================
   TAMBAH / UPDATE SUARA
========================= */
if(isset($_POST['simpan'])){
    $id   = intval($_POST['id']);
    $kandidat = intval($_POST['kandidat']);
    $jumlah   = intval($_POST['jumlah']);

    if($id == 0){
        mysqli_query($koneksi,"INSERT INTO suara(id_kandidat,jumlah) VALUES('$kandidat','$jumlah')");
    }else{
        mysqli_query($koneksi,"UPDATE suara SET id_kandidat='$kandidat', jumlah='$jumlah' WHERE id='$id'");
    }

    header("Location: lihat_suara.php");
}

/* =========================
   HAPUS
========================= */
if(isset($_GET['hapus'])){
    $id = intval($_GET['hapus']);
    mysqli_query($koneksi,"DELETE FROM suara WHERE id='$id'");
    header("Location: lihat_suara.php");
}

/* =========================
   DATA EDIT
========================= */
$editData=null;
if(isset($_GET['edit'])){
    $id = intval($_GET['edit']);
    $editData = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM suara WHERE id='$id'"));
}

/* =========================
   AMBIL DATA SUARA (ID URUT)
========================= */
$data = mysqli_query($koneksi,"
SELECT suara.*, kandidat.nama_kandidat 
FROM suara 
JOIN kandidat ON suara.id_kandidat = kandidat.id
ORDER BY suara.id ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Suara</title>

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
.sidebar h2{text-align:center;margin-bottom:25px}
.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
    margin-bottom:10px;
}
.menu a:hover{background:rgba(255,255,255,.15)}

/* MAIN */
.main{
    flex:1;
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    margin-bottom:25px;
}

h1{margin-bottom:15px;color:#8b0000}

input,select{
    width:100%;
    padding:10px;
    margin-bottom:12px;
    border-radius:8px;
    border:1px solid #ddd;
}

button{
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    border:none;
    padding:10px 18px;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border-bottom:1px solid #eee;
}
th{background:#fafafa}

.aksi a{
    text-decoration:none;
    margin-right:10px;
    font-weight:600;
}
.edit{color:#2980b9}
.hapus{color:red}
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

<!-- MAIN -->
<div class="main">

    <h1>Data Perolehan Suara</h1>

    <!-- FORM -->
    <div class="card">
        <h3><?= $editData ? "Edit Suara" : "Tambah Suara" ?></h3>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $editData['id'] ?? 0 ?>">

            <select name="kandidat" required>
                <option value="">-- Pilih Kandidat --</option>
                <?php
                $k = mysqli_query($koneksi,"SELECT * FROM kandidat ORDER BY nomor_urut ASC");
                while($d=mysqli_fetch_assoc($k)){
                    $sel = ($editData && $editData['id_kandidat']==$d['id']) ? "selected" : "";
                    echo "<option value='$d[id]' $sel>$d[nomor_urut] - $d[nama_kandidat]</option>";
                }
                ?>
            </select>

            <input type="number" name="jumlah" placeholder="Jumlah suara"
            value="<?= $editData['jumlah'] ?? '' ?>" required>

            <button name="simpan">💾 Simpan</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card">
        <h3>Daftar Data Suara</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Kandidat</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php while($d=mysqli_fetch_assoc($data)){ ?>
            <tr>
                <td><?= $d['id'] ?></td>
                <td><?= $d['nama_kandidat'] ?></td>
                <td><?= $d['jumlah'] ?></td>
                <td><?= $d['tanggal'] ?></td>
                <td class="aksi">
                    <a class="edit" href="?edit=<?= $d['id'] ?>">Edit</a>
                    <a class="hapus" href="?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>
</body>
</html>