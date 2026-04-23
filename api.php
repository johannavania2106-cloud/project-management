<?php
$conn = mysqli_connect("localhost","root","","project_management");

// ================= GET =================
if($_GET['action']=="get"){

    $result = mysqli_query($conn,"SELECT * FROM projects");
    $projects = [];

    while($p = mysqli_fetch_assoc($result)){

        $tasks = [];
        $tq = mysqli_query($conn,"SELECT * FROM tasks WHERE project_id=".$p['id']);

        while($t = mysqli_fetch_assoc($tq)){

    $task = [
        "nama"=>$t['nama'],
        "desc"=>$t['deskripsi'],
        "status"=>$t['status'],
        "days"=> json_decode($t['days'], true) ?? [],
        "start"=>$t['start_date'],
        "end"=>$t['end_date']
    ];

    $tasks[] = $task;
}

        $projects[] = [
            "id"=>$p['id'],
            "name"=>$p['name'],
            "by"=>$p['by_name'],
            "manager"=>$p['manager'],
            "start"=>$p['start_date'],
            "end"=>$p['end_date'],
            "tasks"=>$tasks
        ];
    }

    echo json_encode($projects);
}

// ================= SAVE =================
if($_GET['action']=="save"){

    $data = json_decode(file_get_contents("php://input"), true);

    mysqli_query($conn,"DELETE FROM projects");
    mysqli_query($conn,"DELETE FROM tasks");

    foreach($data as $p){

        mysqli_query($conn,"INSERT INTO projects 
        (name,by_name,manager,start_date,end_date)
        VALUES (
            '".$p['name']."',
            '".$p['by']."',
            '".$p['manager']."',
            '".$p['start']."',
            '".$p['end']."'
        )");

        $pid = mysqli_insert_id($conn);

        foreach($p['tasks'] as $t){

            $days = json_encode($t['days']);

            mysqli_query($conn,"INSERT INTO tasks
            (project_id,nama,deskripsi,status,days,start_date,end_date)
           VALUES (
    $pid,
    '".$t['nama']."',
    '".$t['desc']."',
    '".$t['status']."',
    '$days',
    '".$t['start']."',
    '".$t['end']."'
)");
        }
    }

    echo "ok";
}

// ================= ADD PROJECT =================
if($_GET['action']=="add"){

    mysqli_query($conn,"
        INSERT INTO projects
        (name,by_name,manager,start_date,end_date)
        VALUES
        ('Project Baru','','','','')
    ");

    echo mysqli_insert_id($conn);
}

// ================= DELETE PROJECT =================
if($_GET['action']=="delete"){

    $id = $_GET['id'];

    mysqli_query($conn,"DELETE FROM tasks WHERE project_id=$id");
    mysqli_query($conn,"DELETE FROM projects WHERE id=$id");

    echo "deleted";
}
?>