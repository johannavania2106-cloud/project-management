<?php

session_start();

/* hanya admin */

if($_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

/* koneksi */

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "project_management"
);

/* ambil id */

$id = $_GET['id'];

/* ambil data user */

$result = mysqli_query($conn,
"SELECT * FROM users
WHERE id='$id'"
);

$user = mysqli_fetch_assoc($result);

/* jika submit */

if(isset($_POST['submit'])){

$username = $_POST['username'];
$role = $_POST['role'];

mysqli_query($conn,
"UPDATE users
SET username='$username',
role='$role'
WHERE id='$id'"
);

header("Location:list_user.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit User</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
    padding:20px;
}

.box{

    width:350px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

input,select{

    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:14px;
    border-radius:6px;
    border:1px solid #ccc;
}

button{

    width:100%;
    padding:10px;
    background:#0984e3;
    border:none;
    color:white;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#0767b1;
}

</style>

</head>

<body>

<div class="box">

<h2>✏ Edit User</h2>

<form method="POST">

<label>Username</label>

<input 
type="text" 
name="username"
value="<?php echo $user['username']; ?>"
required
>

<label>Role</label>

<select name="role">

<option value="user"
<?php if($user['role']=='user') echo "selected"; ?>
>
User
</option>

<option value="admin"
<?php if($user['role']=='admin') echo "selected"; ?>
>
Admin
</option>

</select>

<button type="submit" name="submit">
Update User
</button>

</form>

</div>

</body>
</html>