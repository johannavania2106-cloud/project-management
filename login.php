<?php
include 'cek_ip.php';
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Project Timeline</title>

<style>

body{
    margin:0;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background: linear-gradient(135deg,#89f7fe,#66a6ff);
} /* ⚠️ INI YANG TADI KURANG */

/* container */

.container{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* box login */

.login-box{

    width:360px;

    padding:35px;

    background:white;

    border-radius:16px;

    box-shadow:0 15px 35px rgba(0,0,0,0.2);

    text-align:center;
}

/* title */

.title{
    font-size:24px;
    font-weight:bold;
    margin-bottom:5px;
}

.subtitle{
    font-size:13px;
    color:#777;
    margin-bottom:18px;
}

/* input */

input{

    width:100%;

    padding:12px;

    margin:6px 0;

    border:1px solid #ccc;

    border-radius:8px;

    font-size:14px;

    text-align:center;

    box-sizing:border-box;
}

input::placeholder{
    text-align:center;
}

/* captcha */

.captcha-box{

    margin-top:6px;
    margin-bottom:6px;

    display:flex;

    flex-direction:column;

    align-items:center;

    gap:2px; /* jarak diperkecil */
}

#captchaImg{

    margin:2px 0; /* diperkecil */

    border:1px solid #ccc;

    border-radius:6px;

    padding:4px;

    background:white;
}

/* tombol */

button{

    width:100%;

    padding:12px;

    margin-top:10px;

    background:#4facfe;

    border:none;

    color:white;

    font-size:15px;

    border-radius:8px;

    cursor:pointer;

    transition:0.2s;
}

button:hover{
    background:#2f8cff;
}

/* footer */

.footer{
    margin-top:15px;
    font-size:12px;
    color:#888;
}

/* error */

.error{
    color:red;
    font-size:13px;
    margin-bottom:8px;
}

</style>

</head>

<body>

<div class="container">

<div class="login-box">

<div class="title">
Project Timeline
</div>

<div class="subtitle">
Login to continue
</div>

<?php
if(isset($_GET['error'])){

    if($_GET['error']=="captcha"){
        echo "<div class='error'>Captcha salah</div>";
    }

    if($_GET['error']=="password"){
        echo "<div class='error'>Password salah</div>";
    }

    if($_GET['error']=="username"){
        echo "<div class='error'>Username tidak ditemukan</div>";
    }

    if($_GET['error']=="locked"){
        echo "<div class='error'>
        Terlalu banyak percobaan login.<br>
        Silakan tunggu beberapa menit.
        </div>";
    }

}
?>

<form method="POST" action="cek_login.php">

<input 
type="text" 
name="username" 
placeholder="Username" 
required
>

<input 
type="password" 
name="password" 
placeholder="Password" 
required
>

<!-- CAPTCHA -->

<div class="captcha-box">

<img 
src="captcha.php" 
id="captchaImg"
onclick="refreshCaptcha()"
style="cursor:pointer;"
title="Klik untuk refresh captcha">

<input 
type="text" 
name="captcha" 
placeholder="Masukkan kode captcha"
required
>

</div>

<button type="submit">
Login
</button>

</form>

<div class="footer">
Project Management System
</div>

</div>

</div>

<script>

/* refresh captcha */

function refreshCaptcha(){

    document.getElementById("captchaImg").src =
    "captcha.php?" + Date.now();

}

/* auto refresh kalau captcha salah */

window.onload = function(){

    const urlParams =
    new URLSearchParams(window.location.search);

    if(urlParams.get("error") == "captcha"){

        refreshCaptcha();

    }

}

</script>

</body>
</html>