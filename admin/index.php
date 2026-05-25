<?php

session_start();
if(!isset($_SESSION['loggedin'])){header("location: ./login.php");}
if($_SESSION['access'] == "admin" ){
    $disabled = "";
    $subadmin = "";
    $terms = "";
}
elseif($_SESSION['access'] == "subadmin"){
    $disabled = 'disabled data-bs-toggle="tooltip title="You don\'t have access to this operation"';
    $subadmin = "SUB-";
    $terms = "You dont have access to operations like delete and edit as you are a sub-admin. But you can add users and create blog posts. Contact Admin for more info";
}
else{
    header("location: ./login.php");
}
include '../config/config.php';

//Handling Delete operation
if(isset($_GET['del']) && $_GET['del'] != ""){
	$deleteid = $_GET['del'];
	mysqli_query($conn, "DELETE FROM posts WHERE `id` = $deleteid");
    header('location: index.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Venugopal Bedar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <!-- Linking Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>
</head>

<body>
    <!--Navigation Bar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../"><img src="../images/my image.png" alt="venu" style="height: 44px;
    border: 2px solid white;
    border-radius: 50%;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="../">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Posts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="../blog">Blog</a>
                    </li>
                </ul>
            </div>
           
            <a class="btn btn-outline-danger" href='../logout/logout.php'>Log
                Out</a>
        </div>
    </nav>
    <div class="container"><br>
        <h1 align="center"><?php echo $subadmin; ?>ADMIN PANEL</h1><br>
        
    <h2 class="d-inline mx-3">Blog Posts</h2><a href="add.php" class="btn btn-primary float-end mx-3">Add Post</a><br><br>
    <ul class="list-group">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY `id` DESC");
        while($row = mysqli_fetch_array($result)){
            // echo "<div><a href='blog.php?id=". $row['id']. "' class=''>". $row['title'] ."</a>".$row['status']." <a href='admin.php?status=".$row['id']."' class='btn-secondary'>Toggle Active/Inactive</a> <a class='btn-primary' name='editbtn' href='edit.php?id=".$row['id']."'>Edit</a><a href='admin.php?del=". $row['id']. "' class='btn-danger'>Delete</a></div>";
            echo '<li class="list-group-item d-flex justify-content-between align-items-center"><a href="../'.$row['url'].'" class="">
            '.$row['title'].'</a>
            <div class"">';
            if($row['status'] == 'inactive'){
                echo'
            <span class="badge bg-danger">Deactivated</span>';
            }echo '
            <span class="badge bg-info text-dark">'.$row['author'].'</span>';
            if($row['author'] == 'Sagar MH'){
                echo '
            <a href="edit.php?id='.$row['id'].'" class="btn btn-secondary" >Edit</a>
            <a href="index.php?del='.$row['id'].'" class="btn btn-danger" >Delete</a>';
            }else{
                echo '
                <a href="edit.php?id='.$row['id'].'" class="btn btn-secondary '.$disabled.'" >Edit</a>
            <a href="index.php?del='.$row['id'].'" class="btn btn-danger '.$disabled.'" >Delete</a>
                ';
            }}?>
            </div>
          </li>
    
    </ul>
    </div><br><br>
    <div class="container">
    <h2 class="d-inline mx-3">User Accounts</h2><a href="adduser.php" class="btn btn-primary float-end mx-3">Add User</a><br><br>
    <table class="table table-striped">
    <thead>
        <tr>
        <th scope="col">id</th>
        <th scope="col">Username</th>
        <th scope="col">Email</th>
        <th scope="col">Created At</th>
        <th scope="col">Access</th>
        <th scope="col">Operation</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM website");
        while($row = mysqli_fetch_array($result)){
        //     echo '<li class="list-group-item d-flex justify-content-between align-items-center"><a href="../blog.php?id='.$row['id'].'">
        //     '.$row['title'].'</a>
        //     <div class"">

        //     <a href="edit.php?id='.$row['id'].'" class="btn btn-secondary">Edit</a>
        //     <a href="index.php?del='.$row['id'].'" class="btn btn-danger">Delete</a>
        //     </div>
        //   </li>
        //   ';
          echo '
          <tr>
          <th scope="row">'.$row['id'].'</th>
          <td>'.$row['username'].'</td>
          <td>'.$row['email'].'</td>
          <td>'.$row['created_at'].'</td>
          <td>'.$row['access'].'</td>
          <td><a href="accountoperation.php?edit='.$row['id'].'" class="btn btn-sm btn-secondary '.$disabled.'">Edit</a>
          <a href="accountoperation.php?del='.$row['id'].'" class="btn btn-sm btn-danger '.$disabled.'">Delete</a>
          </td>
        </tr>
          ';
        }
    ?>
    </tbody>
    </table>
    </div>
    <small><?php echo $terms;  ?></small><br><br><br>

</body>

</html>