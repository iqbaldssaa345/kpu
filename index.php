<?php
include "config/koneksi.php";

$sliderAtas  = mysqli_query($koneksi,"SELECT * FROM slider WHERE posisi='atas' AND status='aktif' ORDER BY id DESC");
$sliderBawah = mysqli_query($koneksi,"SELECT * FROM slider WHERE posisi='bawah' AND status='aktif' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sistem Informasi Hitung Cepat Pilkada</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

body{
    background:url('assets/img/kp.png') no-repeat center center/cover;
    height:100vh;
    color:white;
}

.overlay{
    background:linear-gradient(to bottom,rgba(0,0,0,.45),rgba(0,0,0,.85));
    height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

/* ===== SLIDER ===== */
.slider{
    position:relative;
    height:90px;
    overflow:hidden;
    background:rgba(0,0,0,.35);
    backdrop-filter:blur(10px);
}

.slide{
    position:absolute;
    width:100%;
    height:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    opacity:0;
    transition:opacity 1s ease-in-out;
}

.slide.active{opacity:1}

.slide img{
    height:70px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,.5);
}

/* ===== KONTEN ===== */
.center{
    display:flex;
    justify-content:center;
    align-items:center;
}

.box{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(16px);
    padding:45px 70px;
    border-radius:22px;
    box-shadow:0 10px 40px rgba(0,0,0,.7);
    text-align:center;
}

h1{font-size:42px;margin-bottom:10px}
.subtitle{margin-bottom:25px;opacity:.9}

#clock{font-size:24px;color:#ffd700;margin-bottom:25px}

.btn{
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    padding:14px 40px;
    border-radius:50px;
    color:black;
    text-decoration:none;
    font-weight:bold;
}

.footer{
    text-align:center;
    font-size:13px;
    padding:12px;
    opacity:.85;
}
</style>
</head>

<body>

<div class="overlay">

    <!-- ===== SLIDER ATAS ===== -->
    <div class="slider" id="sliderAtas">
        <?php $i=0; if(mysqli_num_rows($sliderAtas)>0){ ?>
            <?php while($s=mysqli_fetch_assoc($sliderAtas)){ ?>
                <div class="slide <?php if($i==0) echo 'active'; ?>">
                    <img src="assets/img/slider/<?php echo $s['gambar']; ?>" alt="">
                </div>
            <?php $i++; } ?>
        <?php } ?>
    </div>

    <!-- ===== KONTEN ===== -->
    <div class="center">
        <div class="box">
            <h1>Sistem Informasi Hitung Cepat Pilkada</h1>
            <div class="subtitle">Transparan • Real Time • Terpercaya</div>
            <div id="clock"></div>
            <a href="auth/login.php" class="btn">🔐 Login ke Sistem</a>
        </div>
    </div>

    <!-- ===== SLIDER BAWAH ===== -->
    <div class="slider" id="sliderBawah">
        <?php $i=0; if(mysqli_num_rows($sliderBawah)>0){ ?>
            <?php while($b=mysqli_fetch_assoc($sliderBawah)){ ?>
                <div class="slide <?php if($i==0) echo 'active'; ?>">
                    <img src="assets/img/slider/<?php echo $b['gambar']; ?>" alt="">
                </div>
            <?php $i++; } ?>
        <?php } ?>
    </div>

    <div class="footer">
        © <?php echo date("Y"); ?> Quick Count Pilkada
    </div>

</div>

<script>
function sliderFade(containerId){
    const slides = document.querySelectorAll("#"+containerId+" .slide");
    let i = 0;
    setInterval(()=>{
        slides[i].classList.remove("active");
        i = (i+1) % slides.length;
        slides[i].classList.add("active");
    },4000);
}

sliderFade("sliderAtas");
sliderFade("sliderBawah");

function updateClock(){
    const now = new Date();
    const waktu = now.toLocaleTimeString('id-ID');
    const tanggal = now.toLocaleDateString('id-ID',{
        weekday:'long',year:'numeric',month:'long',day:'numeric'
    });
    document.getElementById("clock").innerHTML = tanggal+"<br>"+waktu;
}
setInterval(updateClock,1000);
updateClock();
</script>

</body>
</html>
