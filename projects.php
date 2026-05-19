<?php
include 'cek_ip.php';
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>List Project</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    padding:20px;
    margin-left:220px;
}

/* SIDEBAR */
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

/* HEADER */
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

/* BUTTON */
.btn{
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:500;
    border:none;
    cursor:pointer;
}

.btn-create{ background:#00b894; }
.btn-user{ background:#0984e3; }
.btn-delete{ background:#d63031; }

/* CARD PROJECT */
.box{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="index.php">🏠 Dashboard</a>
    <a href="projects.php">📁 List Project</a>

    <?php if($_SESSION['role']=='admin'){ ?>
        <a href="activity_log.php">📋 Activity Log</a>
        <a href="create_user.php">👤 Create User</a>
        <a href="list_user.php">👥 List User</a>
        <a href="ip_whitelist.php">🌐 Daftar IP</a>
    <?php } ?>

    <a href="change_password.php">🔒 Change Password</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- HEADER -->
<div class="top-header">
    <div><b>📁 Project Management</b></div>
    <div><?php echo $_SESSION['username']; ?></div>
</div>

<h2>📁 List Project</h2>

<button class="btn btn-create" onclick="tambahProject()">➕ Tambah Project</button>

<br><br>

<div id="list"></div>

<script>

let projects = [];

async function loadData(){
    let res = await fetch("api.php?action=get");
    projects = await res.json();
    loadList();
}

function loadList(){

    let html = "";

    projects.forEach((p)=>{

        html += `
<div class="box">
    <b>${p.name || "Project Tanpa Nama"}</b><br>
    <small>${p.start || "-"} s/d ${p.end || "-"}</small><br><br>

    <button class="btn btn-user" onclick="buka(${p.id})">📂 Buka</button>
    <button class="btn btn-delete" onclick="hapusProject(${p.id})">🗑️ Hapus</button>
</div>
`; 
    });

    document.getElementById("list").innerHTML = html;
}

function buka(id){
    window.location.href = "detail.php?id="+id;
}

async function tambahProject(){
    let res = await fetch("api.php?action=add");
    let id = await res.text();
    id = id.trim();
    window.location.href = "detail.php?id="+id;
}

async function hapusProject(id){
    if(!confirm("Yakin mau hapus project ini?")) return;
    await fetch("api.php?action=delete&id="+id);
    loadData();
}

loadData();

</script>

</body>
</html>