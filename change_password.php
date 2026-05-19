<?php
include 'cek_ip.php';
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost","root","","project_management");

$username = $_SESSION['username'];
$force = isset($_GET['force']);

if(isset($_POST['submit'])){

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    /* VALIDASI PASSWORD */

if(
strlen($new) < 8 ||
!preg_match("/[A-Z]/", $new) ||
!preg_match("/[a-z]/", $new) ||
!preg_match("/[0-9]/", $new)
){

echo "<script>
alert('Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, dan angka!');
window.history.back();
</script>";

exit;

}

    // ambil user dari DB
    $query = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    // VALIDASI
    if(!password_verify($old, $user['password'])){
        $error = "Password lama salah!";
    }
    elseif(strlen($new) < 6){
        $error = "Password minimal 6 karakter!";
    }
    elseif($new != $confirm){
        $error = "Konfirmasi password tidak cocok!";
    }
    else{

        $hash = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn,"
UPDATE users SET 
password='$hash',
must_change_password=0,
password_changed_at=NOW()
WHERE username='$username'
");

        // ⭐ INI TARUH DI SINI
        $_SESSION['must_change_password'] = 0;

        // activity log
        mysqli_query($conn,"
        INSERT INTO activity_log (username,activity)
        VALUES ('$username','Mengganti password')
        ");

        $success = "Password berhasil diubah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Change Password</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    padding:20px;
}

/* HEADER SAMA */
.top-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:white;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

.user-area{
    display:flex;
    align-items:center;
    gap:10px;
}

.logout-btn{
    background:#ff4d4d;
    color:white;
    padding:8px 16px;
    border-radius:6px;
    text-decoration:none;
}

/* FORM */
.box{
    max-width:400px;
    margin:auto;
    background:white;
    padding:30px;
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
}

input{
    width:100%;
    padding:10px;
    margin:8px 0 15px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    background:#0984e3;
    border:none;
    color:white;
    border-radius:8px;
    cursor:pointer;
}

.msg{
    padding:10px;
    border-radius:6px;
    margin-bottom:15px;
    font-size:13px;
}

.error{
    background:#ffe0e0;
    color:#c0392b;
}

.success{
    background:#e0ffe5;
    color:#27ae60;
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

<div class="top-header">
    <div><b>🔒 Change Password</b></div>

    <div class="user-area">
        <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="box">

<h2>Update Password</h2>

<?php if(isset($error)){ ?>
<div class="msg error">
* Kata sandi minimal 8 karakter <br>
* Harus mengandung huruf kapital <br>
* Harus mengandung huruf kecil <br>
* Harus mengandung angka
</div>
<?php } ?>

<?php if(isset($success)){ ?>
<div class="msg success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST">

<label>Password Lama</label>
<input type="password" name="old_password" required>

<label>Password Baru</label>
<input type="password" name="new_password" required>

<small style="color:red; display:block; margin-bottom:10px;">
*Kata sandi minimal 8 karakter yang kuat harus menggabungkan huruf kapital, huruf kecil, dan angka
</small>

<label>Konfirmasi Password</label>
<input type="password" name="confirm_password" required>

<button type="submit" name="submit">Update Password</button>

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