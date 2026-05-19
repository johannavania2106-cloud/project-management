<?php
session_start();

if($_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

/* tambah IP */

if(isset($_POST['submit'])){

    $segment = $_POST['segment'];
$ip = $_POST['ip_address'];
$ket = $_POST['keterangan'];

mysqli_query($conn,"
INSERT INTO ip_whitelist (segment, ip_address, keterangan)
VALUES ('$segment','$ip','$ket')
");

    header("Location: ip_whitelist.php");
    exit;
}

/* hapus */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"
    DELETE FROM ip_whitelist
    WHERE id='$id'
    ");

    header("Location: ip_whitelist.php");
    exit;
}

$data = mysqli_query($conn,"
SELECT * FROM ip_whitelist
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar IP</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    padding:20px;
    margin-left:220px;
}

.sidebar{
    width:220px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:#2c3e50;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:white;
    padding:12px 20px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#34495e;
}

.box{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    margin-bottom:20px;
}

h2{
    margin-top:0;
}

input{
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
    margin-right:10px;
}

button{
    padding:10px 14px;
    border:none;
    border-radius:6px;
    background:#0984e3;
    color:white;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

.delete{
    background:#d63031;
    color:white;
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
}

</style>
</head>

<body>

<div class="sidebar">

    <a href="index.php">🏠 Dashboard</a>

    <a href="projects.php">📁 List Project</a>

    <a href="activity_log.php">📋 Activity Log</a>

    <a href="create_user.php">👤 Create User</a>

    <a href="list_user.php">👥 List User</a>

    <a href="ip_whitelist.php">🌐 Daftar IP</a>

    <a href="change_password.php">🔒 Change Password</a>

    <a href="logout.php">🚪 Logout</a>

</div>

<div class="box">

<h2>🌐 Daftar IP Whitelist</h2>

<form method="POST">

<input
type="text"
name="segment"
placeholder="Segment IP. Contoh: 192.168.24."
required
>

<input
type="text"
name="ip_address"
placeholder="IP Address. Contoh: 192.168.24.10"
required
>

<input
type="text"
name="keterangan"
placeholder="Keterangan"
>

<button type="submit" name="submit">
Tambah IP
</button>

</form>

</div>

<div class="box">

<table>

<tr>
<th>No</th>
<th>Segment IP</th>
<th>IP Address</th>
<th>Keterangan</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;

while($row = mysqli_fetch_assoc($data)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $row['segment']; ?></td>
<td><?php echo $row['ip_address']; ?></td>
<td><?php echo $row['keterangan']; ?></td>
<td>
    <a class="delete"
    href="ip_whitelist.php?hapus=<?php echo $row['id']; ?>"
    onclick="return confirm('Yakin hapus IP ini?')">
    Hapus
    </a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>