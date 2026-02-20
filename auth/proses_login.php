<?php
session_start();
include "../config/koneksi.php";

$user = $_POST['username'];
$pass = md5($_POST['password']);

$query = mysqli_query($koneksi,"SELECT * FROM users WHERE username='$user' AND password='$pass'");
$data = mysqli_fetch_array($query);

if($data){
    $_SESSION['id'] = $data['id'];
    $_SESSION['nama'] = $data['nama'];
    $_SESSION['role'] = $data['role'];

    if($data['role']=="admin"){
        header("Location: ../admin/index.php");
    }elseif($data['role']=="petugas"){
        header("Location: ../petugas/index.php");
    }else{
        header("Location: ../pengunjung/index.php");
    }
}else{
    echo "Login gagal!";
}
?>
