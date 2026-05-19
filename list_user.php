<?php
include 'cek_ip.php';

session_start();

/* cek login dulu */

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

/* hanya admin */

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

/* koneksi database */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

/* ambil data user */

$result = mysqli_query($conn,
"SELECT * FROM users");

?>

<!DOCTYPE html>
<html>
<head>

<title>List User</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    padding:20px;
}

.box{
    width:700px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

a{
    text-decoration:none;
    margin-right:8px;
}

.btn{
    padding:6px 10px;
    border-radius:6px;
    color:white;
}

.edit{
    background:#0984e3;
}

.delete{
    background:#d63031;
}

.top-btn{
    margin-bottom:15px;
    display:inline-block;
    padding:8px 12px;
    background:#00b894;
    color:white;
    border-radius:6px;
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

<h2>👥 List User</h2>

<a href="create_user.php" class="top-btn">
➕ Create User
</a>

<table>

<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php
$no = 1;
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td>
<?php echo $no++; ?>
</td>

<td>
<?php echo $row['username']; ?>
</td>

<td>
<?php echo $row['role']; ?>
</td>

<td>

<a 
href="edit_user.php?id=<?php echo $row['id']; ?>"
class="btn edit">
Edit
</a>

<a 
href="delete_user.php?id=<?php echo $row['id']; ?>"
class="btn delete"
onclick="return confirm('Yakin hapus user?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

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