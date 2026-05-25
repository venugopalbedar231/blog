<?php

session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    header("location: ../signin");
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loggedinpage.css">
    <title>Hello <?php echo ucfirst($_SESSION['username']); ?>, - Venugopal Bedar</title>

    <!-- Linking Bulma CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.2/css/bulma.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <!-- Linking Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="../images/my image.png">

    <!-- Linking Things related to seo -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="I am Venugopal Bedar and I am a good programmer">
    <meta name="keywords" content="venugopal, bedar, venugopal bedar, venugopalbedar">

    <!-- Linking google's html tag for seo -->
    <meta name="google-site-verification" content="npD4UyjgWQGdusJSG7dSXQOuCRyLXxhv-nc9Ab40ELU" />
</head>
<body>
    <!--Navigation Bar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="../"><img src="../images/my image.png" alt="venu" style="height: 44px;
    border: 2px solid white;
    border-radius: 50%;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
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
        <li class="nav-item">
          <a class="nav-link active" href="../blog">Blog</a>
        </li>
    </ul>
</div>
<div class="dropdown" style="    margin-right: 18px;">
  <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
    <img style="height: 25px;" src="https://img.icons8.com/ios-filled/50/000000/guest-male--v1.png"/>
  </button>
  <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
    <li><a class="dropdown-item" href="../settings/change-username.php">Change Username</a></li>
    <li><a class="dropdown-item" href="../settings/change-email.php">Change Email</a></li>
    <li><a class="dropdown-item" href="../settings/change-password.php">Change Password</a></li>

    <li><a class="dropdown-item" style="color:red;" href="../settings/delete-account.php">Delete Account</a></li>

    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="../settings/">Account Settings</a></li>
  </ul>
</div>
<button class="button is-danger is-outlined" onclick="window.location='../logout/logout.php';">Log Out</button>
  </div>
</nav>
    <!-- First Section -->
    <section class="firstsection">
        <div class="firstbox">
            <div class="transperent">

            </div>
            <div class="wlcmimg">
                <img src="../images/my image.png" alt="">
            </div>
            <br>
            <div class="welcometext1">
                <h1>Hello <?php echo ucfirst($_SESSION['username']); ?></h1>
            </div>
            <br>
            <div class="welcometext2">
                <h2>VENUGOPAL BEDAR</h2>
            </div>
            <div class="buttons">
                <button class="homebtn" onclick="location.href = '#';">About Me</button>
                <button class="homebtn" onclick="location.href = '../chat/';">Discussion</button>
                <button class="homebtn" onclick="location.href = '#secondsection';">Code Projects</button>
                <button class="homebtn" onclick="location.href = '../logout/logout.php';">Log Out</button>
            </div>
        </div>
    </section>
    





<?php
include '../common/footer.html';
?>

</body>
</html>