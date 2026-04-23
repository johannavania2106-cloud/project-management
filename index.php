<!DOCTYPE html>
<html>
<head>
<title>List Project</title>

<style>
body { font-family:Arial; background:#f5f7fa; padding:20px; }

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
</style>
</head>

<body>

<h2>📁 List Project</h2>

<button onclick="tambahProject()">➕ Tambah Project</button>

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

    <button onclick="buka(${p.id})">📂 Buka</button>
    <button class="delete-btn" onclick="hapusProject(${p.id})">🗑️ Hapus</button>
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

    id = id.trim(); // ⭐ PENTING

    window.location.href = "detail.php?id="+id;
}

async function hapusProject(id){

    if(!confirm("Yakin mau hapus project ini?")) return;

    await fetch("api.php?action=delete&id="+id);

    loadData(); // reload list
}

loadData();

</script>

</body>
</html>