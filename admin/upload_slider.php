<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/koneksi.php";

/* =======================
   VALIDASI INPUT
======================= */
$judul  = mysqli_real_escape_string($koneksi, $_POST['judul']);
$posisi = mysqli_real_escape_string($koneksi, $_POST['posisi']);

/* =======================
   CEK FILE UPLOAD
======================= */
if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){

    $allowed = ['jpg','jpeg','png','webp'];
    $fileName = $_FILES['gambar']['name'];
    $tmpName  = $_FILES['gambar']['tmp_name'];
    $size     = $_FILES['gambar']['size'];

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    /* validasi ekstensi */
    if(!in_array($ext,$allowed)){
        echo "<script>alert('Format gambar tidak valid!');history.back();</script>";
        exit;
    }

    /* validasi ukuran max 2MB */
    if($size > 2*1024*1024){
        echo "<script>alert('Ukuran gambar maksimal 2MB');history.back();</script>";
        exit;
    }

    /* rename file */
    $newName = "slider_".time().".".$ext;

    /* folder tujuan */
    $uploadDir = "../assets/img/slider/";

    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0777,true);
    }

    move_uploaded_file($tmpName, $uploadDir.$newName);

    /* simpan ke database */
    mysqli_query($koneksi,"
        INSERT INTO slider (judul,gambar,posisi)
        VALUES ('$judul','$newName','$posisi')
    ");

    header("Location: slider.php?status=sukses");
    exit;

}else{
    echo "<script>alert('Gagal upload gambar');history.back();</script>";
}
?>
