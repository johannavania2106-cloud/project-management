<?php include 'cek_ip.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Project Detail</title>

<style>
/* (INI CSS KAMU — TIDAK DIUBAH) */
body {
    font-family: 'Segoe UI', Arial;
    background: linear-gradient(135deg,#f5f7fa,#eef3f9);
    padding:20px;
}

.project-box {
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
}

table {
    border-collapse: collapse;
    width:100%;
    margin-top:10px;
}

th, td {
    border:1px solid #eee;
    font-size:12px;
    padding:6px;
    text-align:center;
}

.title {
    background: linear-gradient(90deg,#4facfe,#6c5ce7);
    color:white;
}

.section {
    background:#ecf0f1;
    font-weight:bold;
    text-align:left;
}

.date-header {
    width:20px;
    font-size:10px;
    background:#2d3436;
    color:white;
}

.date-cell { cursor:pointer; width:20px;
} 

.active {
    background: linear-gradient(180deg,#74b9ff,#0984e3);
}

/* STATUS */
.status-notstarted { background:#fff1f1; }
.status-progress { background:#fff9e6; }
.status-hold { background:#f5f0ff; }
.status-done { background:#eafff5; }

/* PROGRESS */
.progress-box {
    width:100px;
    height:8px;
    background:#f1f3f6;
    border-radius:5px;
    margin:auto;
}

.progress-bar {
    height:8px;
    border-radius:5px;
}

.progress-text { font-size:10px; }

/* OVERDUE */
.overdue {
    color:red;
    font-size:11px;
}

/* BUTTON */
button {
    padding:6px 12px;
    border:none;
    border-radius:6px;
    background:#0984e3;
    color:white;
}

#schedule {
    overflow-x: auto;
    max-width: 100%;
}

#schedule table {
    min-width: 900px;
}

.delete-btn { background:#d63031; }

/* BESARKAN KOLOM TASK */
#schedule table th:nth-child(1),
#schedule table td:nth-child(1){
    min-width: 130px;
    max-width: 130px;
}

/* BESARKAN KOLOM DESCRIPTION */
#schedule table th:nth-child(2),
#schedule table td:nth-child(2){
    min-width: 140px;
    max-width: 140px;
    text-align:left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

tr:hover { background:#f9fbff; }

/* BACKGROUND GELAP */
.modal{
    display:none;
    position:fixed;
    z-index:999;
    left:0;
    top:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    backdrop-filter: blur(3px);
}

/* BOX POPUP */
.modal-content{
    background:white;
    margin:6% auto;
    padding:25px;
    width:420px;
    border-radius:12px;
    box-shadow:0 8px 25px rgba(0,0,0,0.2);
    animation: popupFade 0.2s ease;
}

/* ANIMASI */
@keyframes popupFade{
    from{
        transform:translateY(-20px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

/* LABEL */
.modal-content label{
    font-size:13px;
    font-weight:bold;
}

/* INPUT */
.modal-content input{
    width:100%;
    padding:8px;
    margin-top:4px;
    margin-bottom:12px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:13px;
}

/* DATE 2 KOLOM */
.date-row{
    display:flex;
    gap:10px;
}

.date-row div{
    flex:1;
}

/* BUTTON */
.modal-buttons{
    text-align:right;
    margin-top:10px;
}

.modal-buttons button{
    padding:8px 16px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:13px;
}

/* SAVE BUTTON */
.btn-save{
    background:#4CAF50;
    color:white;
}

/* CANCEL BUTTON */
.btn-cancel{
    background:#ddd;
}

.modal input{
    width:100%;
    padding:6px;
    margin-bottom:10px;
}

</style>
</head>

<body>

<button onclick="window.location.href='index.php'">⬅ Kembali</button>

<div id="content"></div>

<script>

let url = new URLSearchParams(window.location.search);
let projectIndex = url.get("id");
console.log("ID dari URL:", projectIndex);

let projects = [];
let project;

let filterStatus = "All";
let searchText = "";

function saveData(){
    fetch("api.php?action=save",{
        method:"POST",
        body:JSON.stringify(projects)
    });
}

function changeFilter(val){
    filterStatus = val.trim();
    generate();
}

function searchTask(val){
    searchText = val.toLowerCase().trim();
    generate();
}

function getStatusClass(status){
    if(status=="Not Started") return "status-notstarted";
    if(status=="In Progress") return "status-progress";
    if(status=="On Hold") return "status-hold";
    if(status=="Completed") return "status-done";
    return "";
}

function hitungProgress(t){
    if(t.status=="Not Started") return 0;
    if(t.status=="Completed") return 100;

    if(!t.days || t.days.length==0) return 0;

    let total = new Date(
        new Date(project.start).getFullYear(),
        new Date(project.start).getMonth()+1,
        0
    ).getDate();

    return Math.round((t.days.length / total) * 100);
}

function getProgressColor(p){
    if(p <= 30) return "#e74c3c";
    if(p <= 70) return "#f1c40f";
    return "#00b894";
}

function getSummary(){
    let total = project.tasks.length;
    let done = project.tasks.filter(t => t.status=="Completed").length;

    let progress = 0;
    if(total > 0){
        progress = Math.round(
            project.tasks.reduce((a,t)=>a+hitungProgress(t),0) / total
        );
    }

    return {total, done, progress};
}

function isOverdue(t){
    if(!project.end) return false;

    let today = new Date();
    today.setHours(0,0,0,0);

    let parts = project.end.split("-");
    let end = new Date(parts[0], parts[1]-1, parts[2]);
    end.setHours(0,0,0,0);

    return today > end && t.status != "Completed";
}

function render(){

    let s = getSummary();

    let html = `
    <div class="project-box">

    <table>
    <tr><th colspan="40" class="title">Project Management Timeline</th></tr>

    <tr class="section"><td colspan="40">Project Basic Info</td></tr>

    <tr>
    <td>Project Name</td>
    <td colspan="5" contenteditable="true"
    oninput="editProject('name',this.innerText)">
    ${project.name}
    </td>
    </tr>

    <tr>
    <td>Prepared By</td>
    <td colspan="5" contenteditable="true"
    oninput="editProject('by',this.innerText)">
    ${project.by}
    </td>
    </tr>

    <tr>
    <td>Project Manager</td>
    <td colspan="5" contenteditable="true"
    oninput="editProject('manager',this.innerText)">
    ${project.manager}
    </td>
    </tr>

    <tr>
    <td>Start Date</td>
    <td colspan="2">
    <input type="date" value="${project.start}"
    onchange="updateDate('start',this.value)">
    </td>

    <td>End Date</td>
    <td colspan="2">
    <input type="date" value="${project.end}"
    onchange="updateDate('end',this.value)">
    </td>
    </tr>

    <tr class="section">
    <td colspan="40">
    📊 Total Task: ${s.total} | ✅ Completed: ${s.done} | 🚀 Progress: ${s.progress}%
    </td>
    </tr>

    </table>

    <button onclick="openModal()">+ Task</button>

    <input type="text" placeholder="🔍 Cari task..."
    oninput="searchTask(this.value)">

    <select onchange="changeFilter(this.value)">
        <option value="All">All</option>
        <option>Not Started</option>
        <option>In Progress</option>
        <option>On Hold</option>
        <option>Completed</option>
    </select>

    <div id="schedule"></div>

    </div>
    `;

    document.getElementById("content").innerHTML = html;
    generate();
}

function generate(){

    if(!project.start) return;

    let startDate = new Date(project.start);
    let days = new Date(startDate.getFullYear(), startDate.getMonth()+1, 0).getDate();

    let table = `<table><tr>
<th>Task</th>
<th>Description</th>
<th>Status</th>
<th>Progress</th>
<th>Aksi</th>`;

    for(let i=1;i<=days;i++){
        table += `<th class="date-header">${i}</th>`;
    }

    table += `</tr>`;

    project.tasks.forEach((t,i)=>{

        if(filterStatus != "All" && t.status != filterStatus) return;

        if(searchText){
            let nama = (t.nama || "").toLowerCase();
            let desc = (t.desc || "").toLowerCase();
            if(!nama.includes(searchText) && !desc.includes(searchText)) return;
        }

        let progress = hitungProgress(t);

        table += `
        <tr class="${getStatusClass(t.status)}">
        <td contenteditable="true"
title="Start: ${t.start} | End: ${t.end}"
oninput="editTask(${i},'nama',this.innerText)">
${t.nama}
</td>
        <td contenteditable="true" oninput="editTask(${i},'desc',this.innerText)">${t.desc || ""}</td>

        <td>
        <select onchange="editTask(${i},'status',this.value)">
        <option ${t.status=='Not Started'?'selected':''}>Not Started</option>
        <option ${t.status=='In Progress'?'selected':''}>In Progress</option>
        <option ${t.status=='On Hold'?'selected':''}>On Hold</option>
        <option ${t.status=='Completed'?'selected':''}>Completed</option>
        </select>
        ${isOverdue(t) ? '<div class="overdue">⚠ Overdue</div>' : ''}
        </td>

        <td>
        <div class="progress-box">
        <div class="progress-bar" style="width:${progress}%; background:${getProgressColor(progress)}"></div>
        </div>
        <div class="progress-text">${progress}%</div>
        </td>

        <td><button class="delete-btn" onclick="deleteTask(${i})">🗑️</button></td>
        `;

        for(let d=1; d<=days; d++){
            let active = t.days && t.days.includes(d) ? "active" : "";
            table += `<td class="date-cell ${active}" onclick="toggleDay(${i},${d})"></td>`;
        }

        table += `</tr>`;
    });

    table += `</table>`;
    document.getElementById("schedule").innerHTML = table;
}

function toggleDay(i,day){
    let task = project.tasks[i];
    if(!task.days) task.days = [];

    if(task.days.includes(day)){
        task.days = task.days.filter(x => x != day);
    } else {
        task.days.push(day);
    }

    saveData();
    generate();
}

function addTask(){

    if(!project.start || !project.end){
        alert("Isi dulu tanggal Project Start dan End!");
        return;
    }

    project.tasks.push({
        nama:"Task Baru",
        desc:"",
        status:"Not Started",
        days:[],
        start: project.start,
        end: project.start
    });

    saveData();
    render();
}

function editTask(i,f,v){
    project.tasks[i][f]=v;
    saveData();
}

function editProject(f,v){
    project[f]=v;
    saveData();
}

function updateDate(f,v){
    project[f]=v;
    saveData();
    render();
}

function updateTaskDate(i,f,v){

    let startProject = project.start;
    let endProject = project.end;

    if(v < startProject || v > endProject){

        alert("Tanggal task harus di dalam tanggal project!");
        render();
        return;
    }

    project.tasks[i][f] = v;

    saveData();
}

function deleteTask(i){
    project.tasks.splice(i,1);
    saveData();
    render();
}

async function loadData(){
    let res = await fetch("api.php?action=get");
    projects = await res.json();

    project = projects.find(p => p.id == projectIndex);

if(project && !project.tasks){
    project.tasks = [];
}
    console.log("DATA PROJECT:", projects);

    if(!project){
        alert("Project tidak ditemukan!");
        window.location.href="index.php";
        return;
    }

    render();
}

loadData();

function openModal(){

    document.getElementById("taskModal").style.display="block";

    // ambil tanggal project
    let projectStart = project.start;
    let projectEnd = project.end;

    // set batas tanggal di input
    document.getElementById("taskStart").min = projectStart;
    document.getElementById("taskStart").max = projectEnd;

    document.getElementById("taskEnd").min = projectStart;
    document.getElementById("taskEnd").max = projectEnd;
}

function closeModal(){
    document.getElementById("taskModal").style.display="none";
}

function saveTaskFromPopup(){

    let name = document.getElementById("taskName").value;
    let desc = document.getElementById("taskDesc").value;
    let start = document.getElementById("taskStart").value;
    let end = document.getElementById("taskEnd").value;

    if(!name || !start || !end){
        alert("Isi data dulu!");
        return;
    }

    if(start > end){
        alert("Start Date tidak boleh lebih dari End Date!");
        return;
    }

    if(start < project.start || end > project.end){
        alert("Tanggal harus dalam range project!");
        return;
    }

    let newTask = {
        nama: name,
        desc: desc,
        status: "Not Started",
        start: start,
        end: end,
        days: []
    };

    project.tasks.push(newTask);

    autoFillDays(project.tasks.length-1);

    saveData();

    closeModal();

    render();
}

function autoFillDays(index){

    let t = project.tasks[index];

    let startDay = new Date(t.start).getDate();
    let endDay = new Date(t.end).getDate();

    t.days = [];

    for(let d=startDay; d<=endDay; d++){
        t.days.push(d);
    }
}

</script>
<!-- POPUP ADD TASK -->
<div id="taskModal" class="modal">

    <div class="modal-content">

        <div style="display:flex;justify-content:space-between;align-items:center;">

    <h3 style="margin:0;">
        Add New Task
    </h3>

    <span 
        onclick="closeModal()" 
        style="
            cursor:pointer;
            font-size:18px;
            font-weight:bold;
        "
    >
        ×
    </span>

</div>

        <label>Task Name</label>
        <input type="text" id="taskName">

        <label>Description</label>
        <input type="text" id="taskDesc">

        <div class="date-row">

            <div>
                <label>Start Date</label>
                <input type="date" id="taskStart">
            </div>

            <div>
                <label>End Date</label>
                <input type="date" id="taskEnd">
            </div>

        </div>

        <div class="modal-buttons">

            <button 
                class="btn-save"
                onclick="saveTaskFromPopup()"
            >
                Save
            </button>

            <button 
                class="btn-cancel"
                onclick="closeModal()"
            >
                Cancel
            </button>

        </div>

    </div>

</div>

</body>
</html>