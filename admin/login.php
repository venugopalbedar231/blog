<?php
// this script will handle the login system
session_start();

// Check if the user is already logged in or not
if(isset($_SESSION['username'])){
    header("location: ../home");
    exit;
}
require_once '../config/config.php';

$username = $password = "";
$err = $password = "";

// if request method is post
if($_SERVER['REQUEST_METHOD'] == "POST"){
    if(empty(trim($_POST['username'])) || empty(trim($_POST['password']))){
        $err = "Username or Password cannot be empty";
    }
    else{
        $username = strval(trim($_POST['username']));
        $password = trim($_POST['password']);
        // $email = trim($_POST['email']);
        // $_SESSION['email'] = $email; 
    }
    $usernameid = mysqli_real_escape_string($conn, $_POST['username']);
    $sql = "SELECT * FROM `website` WHERE username = '$usernameid'";
    $result = mysqli_query($conn, $sql);
    $final = mysqli_fetch_assoc($result);
    mysqli_free_result($result);
    // echo $final['access'];

    if(empty($err)){
        $sql = "SELECT id, username, password, access FROM website WHERE username = ?";
        // $accesssql = mysqli_query($conn, "SELECT `access` FROM `website` WHERE username = '$username'") or die(mysqli_error($conn));
        
        $stmt = mysqli_prepare($conn, $sql) or die(mysqli_error($conn));
        mysqli_stmt_bind_param($stmt, "s", $param_username);
        $param_username = $username;
        // Try to execute this statemant
        if(mysqli_stmt_execute($stmt)){ 
            mysqli_stmt_store_result($stmt);
            if(mysqli_stmt_num_rows($stmt) == 1){
                mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password, $access);
                if(mysqli_stmt_fetch($stmt)){
                    if(password_verify($password, $hashed_password)){
                        if($final['access'] == "subadmin"){
                            // This means the password is correct. Allow user to log in
                                session_start();
                                $_SESSION['username'] = $username;
                                $_SESSION['id'] = $id;
                                $_SESSION['loggedin'] = true;
                                $_SESSION['access'] = 'subadmin';
                                header("location: ../admin");
                        }
                        elseif($final['access'] == "admin"){
                        // This means the password is correct. Allow user to log in
                            session_start();
                            $_SESSION['username'] = $username;
                            $_SESSION['id'] = $id;
                            $_SESSION['loggedin'] = true;
                            $_SESSION['access'] = 'admin';
                            header("location: ../admin");
                        }
                        else{
                            $err = "You dont have permission to access admin panel";
                        }
                    }
                
                    else{
                        $err = "Password is incorrect";
                    }
                }
            }
            else{
                $err = "No such user. Please check your username.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Venugopal Bedar</title>
       <!-- Linking Favicon -->
       <link rel="shortcut icon" type="image/png" href="../images/my image.png">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

<!-- Linking Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

<style>
    
    * {
        padding: 0;
        margin: 0;
        font-family: 'Source Sans Pro', sans-serif;
    }

    body {
        /* background: url(https://source.unsplash.com/1600x900/?nature,water); */
        background-size: cover;
        background-repeat: no-repeat;
        height: 120vh;
        width: 100%;
    }

    .container {
        /* border: 2px solid black; */
        display: flex;
        flex-direction: column;
        width: 50%;
        margin: auto;
        box-shadow: rgba(0, 0, 0, 0.2) 11px 11px 73px 47px, rgba(0, 0, 0, 0.19) 45px 53px 20px 0px;
        margin-top: 0px;
    }

    .container img {
        width: 100px;
        margin: auto;
        margin-top: 40px;
        margin-bottom: 0;
        border: 4px solid rgb(255, 255, 255);
        border-radius: 2020px;
    }

    .container h1 {
        text-align: center;
        margin-top: 10px;
    }

    .container h2 {
        text-align: center;
        margin-top: 10px;
    }

    .transperent {
        position: absolute;
        background-color: rgb(255, 255, 255);
        height: 667px;
        z-index: -1;
        width: 50%;
        opacity: 0.6;
    }

    .inputs {
        display: inline-block;
        width: 94%;
        padding: 2px;
        margin: 7px;
        margin-top: 6px;
        border-radius: 4px;
        border: 2px solid rgb(0, 0, 0);
        background: none;
        padding-top: 10px;
        padding-bottom: 10px;
        font-size: 16px;
    }

    .small {
        top: 10px;
        text-align: center;
        font-size: 19px;
    }

    .button {
        /* width: 40%;
        margin-top: 0%;
        margin-bottom: 0%;
        padding: 10px;
        border-radius: 21px;
        background: linear-gradient(45deg, #c291d8, #ff5050);
        font-family: 'Source Sans Pro', sans-serif;*/
        display: flex;

        margin: auto;/*
        font-weight: 900; */
    }

    form {
        margin: auto;
        width: 100%;
        align-items: center;
    }

    input::placeholder {
        color: aliceblue;
    }

    /* button:hover {
        background: linear-gradient(45deg, #ff5050, #c291d8);
        transition: 0.5s;
    } */

    button:visited {
        border: none;
    }

    svg {
        display: block;
        margin: auto;
    }

    @media (max-width: 665px) {
        .container {
            width: 75%;
        }
        .transperent {
            width: 75%;
        }
    }
    .loginbtn{
        margin: auto;
    }
</style>
</head>


<body>
    <!--Navigation Bar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href=""><img src="../images/my image.png" alt="venu" style="height: 44px;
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
                        <a class="nav-link active" href="#">About Me</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link active" href="#secondsection">Projects</a>
                    </li> -->
                </ul>
            </div>
            <!-- <div class="dropdown">
  <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    Dropdown button
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
    <li><a class="dropdown-item" href="#">Action</a></li>
    <li><a class="dropdown-item" href="#">Another action</a></li>
    <li><a class="dropdown-item" href="#">Something else here</a></li>
  </ul>
</div> -->
            <button type="button" class="btn btn btn-outline-success" style="margin-right: 12px"
                onclick="window.location='../signin';">Sign In</button>
            <button type="button" class="btn btn-outline-primary" onclick="window.location='../login';">Log In</button>
        </div>
    </nav>
    <div class="container">
        <div class="transperent"></div>
        <img src="../images/my image.png" alt="">
        <h1>Log In to Admin Panel</h1>
        <h2>VENUGOPAL BEDAR</h2>
        <?php
        if(isset($err) && $err != ""){
        echo '<div class="alert alert-danger alert-danger fade show">'.$err.'<button style="float: right;  " type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        }
        ?>
        <form action="" method="post">
            <br><br>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill"
                viewBox="0 0 16 16">
                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
            </svg>
            <input type="text" autocomplete="off" name="username" id="username" placeholder="Enter your username"
                class="inputs">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill"
                viewBox="0 0 16 16">
                <path
                    d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z" />
            </svg>
            <input type="password" autocomplete="off" name="password" id="password" placeholder="Enter your password"
                class="inputs">
            <div class="text-center">
                <button type="submit" align="center" class="text-center  loginbtn btn btn-success">Log In</button>
            </div>
            <br>
            <div class="small">
                <small>Not have an account? <a href="../signin">Create Account Now</a></small>
                <br>
            </div>
        </form>
</body>

</html>