<?php
$host = "localhost";
$user = "root";
$pass = "12345678";
$db   = "quickcount_pilkada";

$koneksi = mysqli_connect($host,$user,$pass,$db);

if(!$koneksi){
    die("Koneksi gagal : ".mysqli_connect_error());
}
?>
