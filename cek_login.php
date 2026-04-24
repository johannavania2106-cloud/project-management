<?php

session_start();

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

/* ambil input */

$username = $_POST['username'];
$password = $_POST['password'];
$captcha = $_POST['captcha'];

/* cek captcha dulu */

if(strtoupper($captcha) != $_SESSION['captcha']){

    header("Location: login.php?error=captcha");
    exit();

}

/* cari user */

$query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE username='$username'"
);

if(mysqli_num_rows($query)==0){

    header("Location: login.php?error=username");
    exit();

}

$user = mysqli_fetch_assoc($query);

/* cek apakah sedang di lock */

if($user['lock_until'] != NULL){

    $now = date("Y-m-d H:i:s");

    if($now < $user['lock_until']){

        header("Location: login.php?error=locked");
        exit();

    }

}

/* cek password */

if(!password_verify(
    $password,
    $user['password']
)){

    $failed = $user['failed_attempts'] + 1;

    /* tentukan waktu lock */

    $minutes = 0;

    if($failed >= 3){

        if($failed == 3)
            $minutes = 3;

        elseif($failed == 4)
            $minutes = 15;

        elseif($failed == 5)
            $minutes = 30;

        elseif($failed == 6)
            $minutes = 60;

        else
            $minutes = 120;
    }

    if($minutes > 0){

        $lock_until = date(
            "Y-m-d H:i:s",
            strtotime("+$minutes minutes")
        );

        mysqli_query(
            $conn,
            "UPDATE users SET
            failed_attempts=$failed,
            lock_until='$lock_until'
            WHERE id=".$user['id']
        );

    }else{

        mysqli_query(
            $conn,
            "UPDATE users SET
            failed_attempts=$failed
            WHERE id=".$user['id']
        );

    }

    header("Location: login.php?error=password");
    exit();

}

/* login berhasil */

/* reset gagal */

mysqli_query(
    $conn,
    "UPDATE users SET
    failed_attempts=0,
    lock_until=NULL
    WHERE id=".$user['id']
);

/* simpan session */

$_SESSION['login'] = true;
$_SESSION['username'] = $username;

/* masuk ke timeline */

header("Location: index.php");

?>