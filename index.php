<?php
session_start();
// if(isset($_SESSION["username"])){
//     header("location: ./login");
//     exit;
//require_once "./config/config.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title of the page -->
    <title>Venugopal Bedar - A Site for Programmers</title>

    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="images/my image.png">

    <!-- Linking homepage.Css -->
    <link rel="stylesheet" href="homepage/home.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <!-- Linking Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous">
    </script>

    <!-- Linking JQuery -->
    <script src="./common/jquery-3.5.1.min.js"></script>

    <!--Linking Bing Search Engine-->
    <meta name="msvalidate.01" content="7733F73CDDCECF3B013A0711306289EA" />

    <!-- Linking Things related to seo -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="I am Venugopal Bedar and I am a good programmer">
    <meta name="keywords" content="venugopal, bedar, venugopal bedar, venugopalbedar">

    <!-- Linking google"s html tag for seo of webiste venugopal.rf.gd -->
    <meta name="google-site-verification" content="npD4UyjgWQGdusJSG7dSXQOuCRyLXxhv-nc9Ab40ELU" />
    <meta name="google-site-verification" content="y-JIkg7E5ShnhdYNkR1asvF6oNapz1vavuM_XocV2LY" />
</head>

<body onload="preloaderSystem()">

    <!-- Preloader -->
    <div class="preloaderarea d-flex justify-content-center" id="preloader">
        <div class="spinner-border pre-loader text-secondary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!--Navigation Bar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href=""><img src="images/my image.png" alt="venu" style="height: 44px;border: 2px solid white; border-radius: 50%;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">About Me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="./blog">Blog</a>
                    </li>
                </ul>
            </div>
            <a class="btn btn-outline-primary" style="margin-right: 12px" href="signin">Sign In</a>
            <a class="btn btn-outline-success" href="login">Log In</a>
        </div>
    </nav>
    <!-- First Section -->
    <section class="firstsection">
        <div class="firstbox">
            <div class="transperent">

            </div>
            <div class="wlcmimg">
                <img src="images/my image.png" alt=".">
            </div>
            <br>
            <div class="welcometext1">
                <h1>Welcome to My Site</h1>
            </div>
            <br>
            <div class="welcometext2">
                <h2>VENUGOPAL BEDAR</h2>
            </div>
            <div class="buttons">
                <button class="homebtn" onclick="location.href = "signin";">Create Account</button>
                <button class="homebtn" onclick="location.href = "login/";">Log In</button>
                <button class="homebtn" onclick="location.href = "#";">Contact</button>
                <button class="homebtn" onclick="location.href = "#";">About Me</button>
                <button class="homebtn" onclick="location.href = "./login/";">Discussion</button>
            </div>
        </div>
    </section>



    <?php
include "./common/footer.html";
?>

        <script type="text/javascript">
            var preloader = document.getElementById("preloader");

            preloaderSystem = () => {        
                preloader.classList.add("d-none") 
            }
        </script>
</body>
</html>