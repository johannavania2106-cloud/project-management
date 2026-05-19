<?php
include 'cek_ip.php';
session_start();

/* hanya admin boleh akses */
if($_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

/* koneksi database */
$conn = mysqli_connect("localhost","root","","project_management");

/* jika form disubmit */
if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $unit = $_POST['unit'];

    /* VALIDASI PASSWORD */

    if(
    strlen($password) < 8 ||
    !preg_match("/[A-Z]/", $password) ||
    !preg_match("/[a-z]/", $password) ||
    !preg_match("/[0-9]/", $password)
    ){

    echo "<script>
    alert('Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka!');
    window.history.back();
    </script>";

    exit;

    }

    /* hash password */
    $hash = password_hash($password, PASSWORD_DEFAULT);

    /* simpan ke database */
    mysqli_query($conn,"
    INSERT INTO users (username,password,role,unit,must_change_password)
    VALUES ('$username','$hash','$role','$unit',1)
    ");

    echo "<script>
    alert('User berhasil dibuat!');
    window.location='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create User</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.box{
    width:320px;
    background:white;
    padding:30px 25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

label{
    font-size:13px;
    font-weight:600;
    display:block;
    margin-bottom:5px;
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#00b894;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    transition:0.2s;
}

button:hover{
    background:#00997a;
}

.sidebar{
    width:220px;
    height:100vh;
    background:#2c3e50;
    position:fixed;
    left:0;
    top:0;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
    font-size:16px;
}

.sidebar a:hover{
    background:#34495e;
}

body{
    margin-left:220px;
}

</style>
</head>

<body>

<div class="box">

<h2>👤 Create User</h2>

<form method="POST">

<label>Unit</label>
<input 
type="text" 
name="unit" 
placeholder="Contoh: IT Department / Finance"
required
>

<label>Username</label>
<input 
type="text" 
name="username" 
required
>

<label>Password</label>
<input 
type="password" 
name="password" 
required
>

<label>Role</label>
<select name="role" required>
    <option value="">-- Pilih Role --</option>
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>

<button type="submit" name="submit">
Create User
</button>

</form>

</div>

<div class="sidebar">

    <a href="index.php">🏠 Dashboard</a>

    <a href="projects.php">📁 List Project</a>

    <a href="activity_log.php">📋 Activity Log</a>

    <a href="create_user.php">👤 Create User</a>

    <a href="list_user.php">👥 List User</a>

    <a href="ip_whitelist.php">🌐 Daftar IP</a>

    <a href="change_password.php">🔐 Change Password</a>

    <a href="logout.php">🚪 Logout</a>

</div>

</body>
</html>