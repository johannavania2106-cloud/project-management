<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

$user_ip = $_SERVER['REMOTE_ADDR'];

$cek = mysqli_query($conn,"
    SELECT * FROM ip_whitelist
    WHERE ip_address='$user_ip'
");

$valid = false;

while($row = mysqli_fetch_assoc($cek)){

    $segment = $row['segment'];

    if(strpos($user_ip, $segment) === 0){
        $valid = true;
        break;
    }
}

if(!$valid){

    echo "
    <div style='
    font-family:Arial;
    background:#f5f7fa;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    '>
        <div style='
        background:white;
        padding:30px;
        border-radius:12px;
        box-shadow:0 4px 12px rgba(0,0,0,0.1);
        text-align:center;
        width:380px;
        '>
            <h2>🚫 Akses Ditolak</h2>
            <p>IP atau segment ini tidak terdaftar untuk mengakses aplikasi ini.</p>
            <small>IP Anda: <b>$user_ip</b></small>
        </div>
    </div>
    ";

    exit;
}

?>