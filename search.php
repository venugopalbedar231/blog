<?php

session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    $isLoggedIn = false;
}
else{
    $isLoggedIn = true;
}
include './config/config.php';
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $sql = "SELECT * FROM `posts` WHERE `title` LIKE '%$search%' OR `metadesc` LIKE '%$search%' OR `metakeywords` LIKE '%$search%' OR `maincontent` LIKE '%$search%' OR `author` LIKE '%$search%'";
    $result = mysqli_query($conn, $sql);
    $queryResult = mysqli_num_rows($result);
}
    ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Here are my blogs where I am going to share my code projects with source code">
    <title>Blog - Venugopal Bedar</title>
    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="../images/my image.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <!-- Linking Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous">
    </script>
    <style>
    body {
        /* background-color: grey; */
    }

    .anchortitle {
        font-size: 32px;
        color: black;
        text-decoration: none;
        font-weight: 500;
    }

    .anchortitle:hover {
        text-decoration: underline;
    }

    .thumbnail {
        width: 100%;
        height: 50vh;
    }

    small {
        font-size: 19px;
    }

    .main-heading {
        font-size: 50px;
        color: red;
    }
    </style>
</head>

<body>
    <!--Navigation Bar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="./"><img src="./images/my image.png" alt="venu" style="height: 44px;
        border: 2px solid white;
        border-radius: 50%;"></a>
            <button class="navbar-toggler" type="bu class=" anchortitle"tton" data-bs-toggle="collapse"
                data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="./">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">About Me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="./blog">Blog</a>
                    </li>
                </ul>
            </div>
            <?php
                if ($isLoggedIn) {
                    echo '<div class="dropdown" style="    margin-right: 18px;">
                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img style="height: 25px;" src="https://img.icons8.com/ios-filled/50/000000/guest-male--v1.png" />
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" href="../settings/change-username.php">Change Username</a></li>
                        <li><a class="dropdown-item" href="../settings/change-email.php">Change Email</a></li>
                        <li><a class="dropdown-item" href="../settings/change-password.php">Change Password</a></li>
    
                        <li><a class="dropdown-item" style="color:red;" href="../settings/delete-account.php">Delete
                                Account</a></li>
    
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="../settings/">Account Settings</a></li>
                    </ul>
                </div>
                <button class="btn btn-outline-danger" href="../logout/logout.php">Log
                    Out</button>';
                }
            else{
                echo '<a class="btn btn-outline-primary" style="margin-right: 12px"
                href="../signin">Sign In</a>
            <a class="btn btn-outline-success" href="../login">Log In</a>';
            }
            ?>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-3">
        <h1 align="center" class="main-heading display-4">Search Results for '<b><?php  echo $search; ?></b>'</h1><br>
        <form action="./search.php" method="get" class="input-group mb-3">
            <input name="search" type="text" class="form-control" placeholder="Search blog..." aria-label="Recipient's username" aria-describedby="button-addon2">
            <button class="btn btn-outline-success" type="submit" id="button-addon2">Search</button>
        </form><?php
        if($queryResult > 0){
        ?>
        <div class="album py-5 bg-light">
            <div class="container">

                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php
                    while($row = mysqli_fetch_array($result)){
                        echo '
                        <div class="col">
                        <div class="card shadow-sm">
                            <img src="'.$row['thumbnail'].'" alt="" width="100%" height="225"><hr>

                            <div class="card-body">
                                <h4 class="card-text"><a href="../'.$row['url'].'" class="stretched-link"
                                        style="text-decoration: none;">'.$row['title'].'</a>
                                </h4>
                                <p class="card-text">'.$row['author'].'</p>
                                <small class="badge rounded-pill bg-secondary" style="font-size: 13px;">'.time_elapsed_string($row['created_at']).'</small>
                            </div>
                        </div>
                    </div>
                    ';
                    }

                ?>
                    
                </div>
            </div>
        </div><?php
    }
else{
    echo "<h4 class='display-6'>There are no results for <b>" . $search."</b></h4>";
}
?>
    </div>

</body>

</html>