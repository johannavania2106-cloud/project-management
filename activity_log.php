<?php
include 'cek_ip.php';

session_start();

/* cek login */
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

/* hanya admin */
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

/* ambil filter */
$username = $_GET['username'] ?? '';
$activity = $_GET['activity'] ?? '';
$date = $_GET['date'] ?? '';
$order = $_GET['order'] ?? 'DESC';

/* query dinamis */
$sql = "SELECT * FROM activity_log WHERE 1=1";

if($username != ''){
    $sql .= " AND username LIKE '%$username%'";
}

if($activity != ''){
    $sql .= " AND activity LIKE '%$activity%'";
}

if($date != ''){
    $sql .= " AND DATE(created_at)='$date'";
}

$sql .= " ORDER BY created_at $order";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Activity Log</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    padding:20px;
    margin-left:220px;
}

/* filter */
.filter-box{
    background:white;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.filter-box input,
.filter-box select{
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}

.filter-box button{
    background:#0984e3;
    color:white;
    border:none;
    padding:8px 12px;
    border-radius:6px;
    cursor:pointer;
}

/* log */
.log-box{
    background:white;
    padding:12px;
    margin-bottom:10px;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

.time{
    font-size:12px;
    color:#888;
}

.reset-btn{
    background:#dfe6e9;
    color:#2d3436;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
    font-size:14px;
    transition:0.2s;
}

.reset-btn:hover{
    background:#b2bec3;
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

    <a href="change_password.php">🔐 Change Password</a>

    <a href="logout.php">🚪 Logout</a>

</div>

<h2>📋 Activity Log</h2>

<!-- FILTER -->
<form method="GET" class="filter-box">

<input 
type="text" 
name="username" 
placeholder="User"
value="<?php echo $username; ?>"
>

<input 
type="text" 
name="activity" 
placeholder="Aktivitas (login, tambah project, dll)"
value="<?php echo $activity; ?>"
>

<input 
type="date" 
name="date"
value="<?php echo $date; ?>"
>

<select name="order">
    <option value="DESC">Terbaru</option>
    <option value="ASC">Terlama</option>
</select>

<button type="submit">🔍 Filter</button>

<a href="activity_log.php" class="reset-btn">
⟲ Reset
</a>

</form>

<!-- LIST -->
<?php while($row = mysqli_fetch_assoc($query)){ ?>

<div class="log-box">

<b><?php echo $row['username']; ?></b>
<?php echo $row['activity']; ?>

<div class="time">
<?php echo $row['created_at']; ?>
</div>

</div>

<?php } ?>

</body>
</html>