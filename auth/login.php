<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Sistem Quick Count</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', Tahoma, sans-serif;
}

body{
    background:url('../assets/img/bg.jpg') no-repeat center center/cover;
    height:100vh;
}

/* overlay gradient */
.overlay{
    background:linear-gradient(135deg,rgba(0,0,0,.7),rgba(139,0,0,.7));
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* card glass */
.card{
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(12px);
    padding:45px;
    width:380px;
    border-radius:18px;
    box-shadow:0 15px 45px rgba(0,0,0,.5);
    text-align:center;
    animation:fade .6s ease;
}

@keyframes fade{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}

.logo{
    font-size:40px;
    margin-bottom:10px;
}

h2{
    margin-bottom:25px;
    color:#8b0000;
    font-weight:700;
}

/* input */
.input-group{
    position:relative;
    margin-bottom:15px;
}

input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:14px;
}

/* button */
button{
    width:100%;
    padding:13px;
    margin-top:10px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#ffcc00,#ff9900);
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 6px 15px rgba(0,0,0,.3);
}

/* error */
.error{
    background:#ffe5e5;
    color:#b30000;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
    font-size:13px;
}

.footer{
    margin-top:18px;
    font-size:13px;
    color:#666;
}
</style>
</head>

<body>

<div class="overlay">
    <div class="card">

        <div class="logo">🗳️</div>
        <h2>Login Sistem Quick Count</h2>

        <?php if(isset($_GET['error'])){ ?>
            <div class="error">Username atau password salah</div>
        <?php } ?>

        <form method="POST" action="proses_login.php">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit">🔐 Masuk ke Sistem</button>
            <button type="button" onclick="window.location.href='../index.php'">🏠 Kembali ke Beranda</button>
        </form>

        <div class="footer">
            © <?php echo date("Y"); ?> Quick Count Pilkada
        </div>

    </div>
</div>

</body>
</html>
