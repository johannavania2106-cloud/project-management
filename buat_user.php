<?php

// username dan password yang mau dibuat
$username = "admin";
$password = "admin123";

// hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// koneksi database
$conn = mysqli_connect("localhost","root","","project_management");

// simpan ke database
mysqli_query($conn,"
INSERT INTO users (username,password)
VALUES ('$username','$hash')
");

echo "User admin berhasil dibuat!";

?>