<?php

session_start();

/* hanya admin */

if($_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

/* koneksi */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

/* ambil id */

$id = $_GET['id'];

/* hapus user */

mysqli_query($conn,
"DELETE FROM users
WHERE id='$id'"
);

header("Location:list_user.php");

?>