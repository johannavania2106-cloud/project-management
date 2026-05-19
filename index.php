<?php
include 'cek_ip.php';
session_start();

/* cek login */
if(isset($_SESSION['must_change_password']) && $_SESSION['must_change_password'] == 1){
    header("Location: change_password.php?force=1");
    exit();
}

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

.box {
    background:white;
    padding:15px;
    margin-bottom:10px;
    border-radius:8px;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

button {
    padding:6px 12px;
    border:none;
    border-radius:6px;
    background:#0984e3;
    color:white;
    cursor:pointer;
}
/* HEADER ATAS */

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


/* LOGO */

.logo-area{

    display:flex;

    align-items:center;

    gap:12px;
}

.logo-icon{

    font-size:28px;
}

.logo-title{

    font-weight:600;

    font-size:16px;
}

.logo-sub{

    font-size:13px;

    color:#777;
}

/* USER AREA */

.user-area{

    display:flex;

    align-items:center;

    gap:12px;
}

.profile-img{

    width:40px;

    height:40px;

    border-radius:50%;
}

/* USER INFO */

.user-info{

    display:flex;

    flex-direction:column;
}

.username{

    font-weight:600;

    font-size:14px;
}

.unit{

    font-size:12px;

    color:#777;
}

/* DIVIDER */

.divider{

    width:1px;

    height:32px;

    background:#e0e0e0;

    margin:0 10px;
}

/* LOGOUT */

.logout-btn{

    background:#ff4d4d;

    color:white;

    padding:8px 18px;

    border-radius:6px;

    text-decoration:none;

    font-size:14px;

    transition:0.2s;
}

.logout-btn:hover{

    background:#e60000;
}

.welcome-sub{

    font-size:13px;

    color:#777;

}

/* WELCOME BANNER */

.welcome-banner{

    display:flex;

    align-items:center;

    gap:20px;

    background:white;

    padding:25px;

    border-radius:14px;

    box-shadow:0 4px 12px rgba(0,0,0,0.08);

    margin-bottom:25px;
}



/* gambar kiri */

.welcome-img{

    width:90px;

    height:90px;

    border-radius:50%;
}

/* teks kanan */

.welcome-text h2{

    margin:0;

    font-size:24px;

    font-weight:600;
}

.welcome-text p{

    margin-top:6px;

    color:#666;

    font-size:14px;
}

.welcome-date{

    margin-top:8px;

    font-size:13px;

    color:#999;
}

.btn {

    padding:8px 14px;

    border-radius:8px;

    text-decoration:none;

    color:white;

    font-weight:500;

    display:inline-block;

    transition:0.2s;
}

/* Activity Log */

.btn-log {
    background:#6c5ce7;
}

/* Create User */

.btn-create {
    background:#00b894;
}

/* List User */

.btn-user {
    background:#0984e3;
}

/* Logout */

.btn-logout {
    background:#d63031;
}

/* Change Password */

.btn-password {
    background:#fdcb6e;
    color:black;
}

.btn:hover {

    opacity:0.9;

    transform:translateY(-2px) scale(1.03);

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

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:15px;
    margin-bottom:25px;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    text-align:center;
}

.card h3{
    margin:0;
    font-size:28px;
}

.card p{
    margin-top:8px;
    font-size:14px;
    color:#666;
}

/* warna */
.total{ border-left:5px solid #0984e3; }
.done{ border-left:5px solid #00b894; }
.progress{ border-left:5px solid #fdcb6e; }
.late{ border-left:5px solid #d63031; }

/* DASHBOARD STATUS SECTION */
.status-section{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
    margin-top:10px;
}

.status-card{
    background:white;
    border-radius:16px;
    padding:24px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
}

.status-card h3{
    margin:0 0 20px;
    font-size:18px;
    color:#2d3436;
}

.status-content{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:25px;
}

.circle-progress{
    width:150px;
    height:150px;
    border-radius:50%;
    background:conic-gradient(#0984e3 0deg, #edf2f7 0deg);
    display:flex;
    align-items:center;
    justify-content:center;
}

.circle-inner{
    width:105px;
    height:105px;
    background:white;
    border-radius:50%;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}

.circle-inner strong{
    font-size:26px;
    color:#2d3436;
}

.circle-inner span{
    font-size:12px;
    color:#777;
}

.status-list{
    flex:1;
}

.status-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:9px 0;
    border-bottom:1px solid #f1f1f1;
    font-size:14px;
}

.status-row:last-child{
    border-bottom:none;
}

.dot{
    width:10px;
    height:10px;
    border-radius:50%;
    display:inline-block;
    margin-right:8px;
}

.dot-total{ background:#0984e3; }
.dot-done{ background:#00b894; }
.dot-progress{ background:#fdcb6e; }
.dot-hold{ background:#6c5ce7; }
.dot-not{ background:#b2bec3; }

</style>
</head>

<body>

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

<div class="top-header">

    <!-- KIRI: LOGO -->

    <div class="logo-area">

        <div class="logo-icon">
            📁
        </div>

        <div class="logo-text">

            <div class="logo-title">
                Project Management
            </div>

            <div class="logo-sub">
                Dashboard
            </div>

        </div>

    </div>

    <!-- KANAN: USER -->

    <div class="user-area">

        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
        class="profile-img">

        <div class="user-info">

            <div class="username">
                <?php echo $_SESSION['username']; ?>
            </div>

            <div class="unit">
                <?php echo $_SESSION['unit'] ?? '-'; ?>
            </div>

        </div>

        <div class="divider"></div>

         <!-- MENU ADMIN -->

    </div>

</div>

<!-- WELCOME BANNER -->

<div class="welcome-banner">

    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
    class="welcome-img">

    <div class="welcome-text">

        <h2>
            Welcome back, 
            <?php echo $_SESSION['username']; ?>! 👋
        </h2>

        <p>
            Manage your projects efficiently 
            and stay on top of your tasks.
        </p>

        <div class="welcome-date">
            <?php echo date("l, d F Y"); ?>
        </div>

    </div>

</div>

<div class="stats">

    <div class="card total">
        <h3 id="total">0</h3>
        <p>📁 Total Projects</p>
    </div>

    <div class="card done">
        <h3 id="done">0</h3>
        <p>✅ Completed Projects</p>
    </div>

    <div class="card progress">
        <h3 id="progress">0</h3>
        <p>⏳ Ongoing Projects</p>
    </div>

    <div class="card late">
        <h3 id="late">0</h3>
        <p>⚠️ Overdue Projects</p>
    </div>

</div>

<div class="status-section">

    <div class="status-card">
        <h3>📊 Project Status</h3>

        <div class="status-content">

            <div class="circle-progress" id="projectCircle">
                <div class="circle-inner">
                    <strong id="projectPercent">0%</strong>
                    <span>Projects</span>
                </div>
            </div>

            <div class="status-list">

                <div class="status-row">
                    <span><span class="dot dot-total"></span>Total Project</span>
                    <b id="projectTotal">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-done"></span>Completed</span>
                    <b id="projectCompleted">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-progress"></span>In Progress</span>
                    <b id="projectProgress">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-not"></span>Not Started</span>
                    <b id="projectNotStarted">0</b>
                </div>

            </div>

        </div>
    </div>

    <div class="status-card">
        <h3>📋 Task Status</h3>

        <div class="status-content">

            <div class="circle-progress" id="taskCircle">
                <div class="circle-inner">
                    <strong id="taskPercent">0%</strong>
                    <span>Tasks</span>
                </div>
            </div>

            <div class="status-list">

                <div class="status-row">
                    <span><span class="dot dot-total"></span>Total Task</span>
                    <b id="taskTotal">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-done"></span>Completed</span>
                    <b id="taskCompleted">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-progress"></span>In Progress</span>
                    <b id="taskProgress">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-hold"></span>On Hold</span>
                    <b id="taskHold">0</b>
                </div>

                <div class="status-row">
                    <span><span class="dot dot-not"></span>Not Started</span>
                    <b id="taskNotStarted">0</b>
                </div>

            </div>

        </div>
    </div>

</div>

<script>

async function loadStats(){

    let res = await fetch("api.php?action=get");
    let projects = await res.json();

    let totalProject = projects.length;

    let projectCompleted = 0;
    let projectProgress = 0;
    let projectNotStarted = 0;
    let projectLate = 0;

    let totalTask = 0;
    let taskCompleted = 0;
    let taskProgress = 0;
    let taskHold = 0;
    let taskNotStarted = 0;

    let today = new Date();
    today.setHours(0,0,0,0);

    projects.forEach(p => {

        let tasks = Array.isArray(p.tasks) ? p.tasks : [];

        if(tasks.length == 0){
            projectNotStarted++;
        }
        else{
            let allCompleted = tasks.every(t => t.status == "Completed");
            let allNotStarted = tasks.every(t => t.status == "Not Started");

            if(allCompleted){
                projectCompleted++;
            }
            else if(allNotStarted){
                projectNotStarted++;
            }
            else{
                projectProgress++;
            }
        }

        if(p.end){
            let end = new Date(p.end);
            end.setHours(0,0,0,0);

            let isCompleted = tasks.length > 0 && tasks.every(t => t.status == "Completed");

            if(end < today && !isCompleted){
                projectLate++;
            }
        }

        tasks.forEach(t => {

            totalTask++;

            if(t.status == "Completed"){
                taskCompleted++;
            }
            else if(t.status == "In Progress"){
                taskProgress++;
            }
            else if(t.status == "On Hold"){
                taskHold++;
            }
            else{
                taskNotStarted++;
            }

        });

    });

    let projectPercent = totalProject > 0
        ? Math.round((projectCompleted / totalProject) * 100)
        : 0;

    let taskPercent = totalTask > 0
        ? Math.round((taskCompleted / totalTask) * 100)
        : 0;

    document.getElementById("total").innerText = totalProject;
    document.getElementById("done").innerText = projectCompleted;
    document.getElementById("progress").innerText = projectProgress;
    document.getElementById("late").innerText = projectLate;

    document.getElementById("projectTotal").innerText = totalProject;
    document.getElementById("projectCompleted").innerText = projectCompleted;
    document.getElementById("projectProgress").innerText = projectProgress;
    document.getElementById("projectNotStarted").innerText = projectNotStarted;
    document.getElementById("projectPercent").innerText = projectPercent + "%";

    document.getElementById("taskTotal").innerText = totalTask;
    document.getElementById("taskCompleted").innerText = taskCompleted;
    document.getElementById("taskProgress").innerText = taskProgress;
    document.getElementById("taskHold").innerText = taskHold;
    document.getElementById("taskNotStarted").innerText = taskNotStarted;
    document.getElementById("taskPercent").innerText = taskPercent + "%";

    document.getElementById("projectCircle").style.background =
        `conic-gradient(#00b894 ${projectPercent * 3.6}deg, #edf2f7 0deg)`;

    document.getElementById("taskCircle").style.background =
        `conic-gradient(#00b894 ${taskPercent * 3.6}deg, #edf2f7 0deg)`;
}

loadStats();

/* biar otomatis update kalau data berubah */
setInterval(loadStats, 3000);

</script>

</body>
</html>