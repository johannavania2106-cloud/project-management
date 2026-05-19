<?php
session_start();

$conn = mysqli_connect("localhost","root","","project_management");

if(!isset($_SESSION['login'])){
    echo json_encode([]);
    exit;
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

// ================= GET =================
if($_GET['action']=="get"){

    if($role == "admin"){
        $result = mysqli_query($conn,"SELECT * FROM projects");
    } else {
        $result = mysqli_query($conn,"
            SELECT * FROM projects 
            WHERE created_by='$username'
        ");
    }

    $projects = [];

    while($p = mysqli_fetch_assoc($result)){

        $tasks = [];

        $tq = mysqli_query($conn,"
            SELECT * FROM tasks 
            WHERE project_id=".$p['id']
        );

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
            "created_by"=>$p['created_by'],
            "tasks"=>$tasks
        ];
    }

    echo json_encode($projects);
}

// ================= SAVE =================
if($_GET['action']=="save"){

    $data = json_decode(file_get_contents("php://input"), true);

    foreach($data as $p){

        $id = $p['id'];

        if($role != "admin"){
            $cek = mysqli_query($conn,"
                SELECT * FROM projects 
                WHERE id='$id' AND created_by='$username'
            ");

            if(mysqli_num_rows($cek) == 0){
                continue;
            }
        }

        mysqli_query($conn,"
            UPDATE projects SET
            name='".$p['name']."',
            by_name='".$p['by']."',
            manager='".$p['manager']."',
            start_date='".$p['start']."',
            end_date='".$p['end']."'
            WHERE id='$id'
        ");

        mysqli_query($conn,"
            DELETE FROM tasks 
            WHERE project_id='$id'
        ");

        foreach($p['tasks'] as $t){

            $days = json_encode($t['days']);

            mysqli_query($conn,"
                INSERT INTO tasks
                (project_id,nama,deskripsi,status,days,start_date,end_date)
                VALUES (
                    '$id',
                    '".$t['nama']."',
                    '".$t['desc']."',
                    '".$t['status']."',
                    '$days',
                    '".$t['start']."',
                    '".$t['end']."'
                )
            ");
        }
    }

    echo "ok";
}

// ================= ADD PROJECT =================
if($_GET['action']=="add"){

    mysqli_query($conn,"
        INSERT INTO projects
        (name,by_name,manager,start_date,end_date,created_by)
        VALUES
        ('Project Baru','','','','','$username')
    ");

    mysqli_query($conn,"
        INSERT INTO activity_log
        (username,activity)
        VALUES
        ('$username','Membuat project baru')
    ");

    echo mysqli_insert_id($conn);
}

// ================= DELETE PROJECT =================
if($_GET['action']=="delete"){

    $id = $_GET['id'];

    if($role == "admin"){
        mysqli_query($conn,"DELETE FROM tasks WHERE project_id=$id");
        mysqli_query($conn,"DELETE FROM projects WHERE id=$id");
    } else {
        mysqli_query($conn,"
            DELETE FROM tasks 
            WHERE project_id IN (
                SELECT id FROM projects 
                WHERE id='$id' AND created_by='$username'
            )
        ");

        mysqli_query($conn,"
            DELETE FROM projects 
            WHERE id='$id' AND created_by='$username'
        ");
    }

    echo "deleted";
}
?>