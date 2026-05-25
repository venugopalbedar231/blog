<?php
session_start();
error_reporting(E_ERROR | E_PARSE);
  include 'server.php';
  include './config/config.php';
  // include './admin/visitcount.php';
  $baseurl = "http://venugopal.rf.gd/";
  if(isset($_GET['id'])){
    $blogId = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM `posts` WHERE `url` = '$blogId'";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $final = mysqli_fetch_assoc($result);
    mysqli_free_result($result);

    if($final['status'] == 'inactive' || $final['url'] !== $blogId){
      die(include('./error/404.html'));
    }
    // mysqli_close($conn);
  }
  $up_count=$final['visits']+1;
//   echo $up_count;
if($_SESSION['access'] != 'admin' && $_SESSION['access'] != 'subadmin'){
  $sql="UPDATE `posts` SET `visits`= '$up_count' WHERE `url` = '$blogId'";
  mysqli_query($conn, $sql) or die(mysqli_error($conn));
}
else{
  
}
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
  //This will redirect user to login page if they are not logged in
  if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true){$isLoggedIn = false;}else{$isLoggedIn = true;}

  $_SESSION['url'] = $_SERVER['REQUEST_URI'];
  // echo $_SESSION['url'];
  ?>
  <!DOCTYPE html>
  <html lang="en">
  <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title><?php echo $final['title']; ?> | Blog | Venugopal Bedar</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

      <!-- Linking Bootstrap JS -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>

      <!-- Linking Prism CSS -->
      <link href="./common/prism.css" rel="stylesheet" />
      
      <!-- Linking Prism JS -->
      <script src="./common/prism.js"></script>
      <script src="./common/jquery-3.5.1.min.js"></script>

      <!-- Youtube Subscribe Buttton  -->
      <script src="https://apis.google.com/js/platform.js"></script>

      <meta name="description" content="<?php echo $final['metadesc']; ?>">
      <meta name="keywords" content="<?php echo $final['metakeywords']; ?>">
      <!-- Linking Favicon -->
      <link rel="shortcut icon" type="image/png" href="images/my image.png">

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
      <meta property="og:url"           content="<?php echo $baseurl.$final['url']; ?>" />

      <meta property="og:type"          content="article" />

      <meta property="og:title"         content="<?php echo $final['title']; ?>" />

      <meta property="og:description"   content="<?php echo $final['metadesc']; ?>" />

      <meta property="og:image"         content="<?php echo $final['thumbnail']; ?>" />
      <!-- Linking PT Sans font to the file -->
      <link rel="preconnect" href="https://fonts.googleapis.com">
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=PT+Sans&display=swap" rel="stylesheet">
      
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  
      <!-- Highlight.js -->
      <!-- <link rel="stylesheet" href="common/highlight/styles/default.css">
      <script src="common/highlight/highlight.min.js"></script>
      <script>hljs.highlightAll();</script> -->
      <!-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> -->
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->
  <style>
	  *{
		  margin: 0;
		  padding: 0;
	  }
	  html, body {
  		overflow-x: hidden;	
		}	
      body{
        scroll-behaviour: smooth;
		position: relative;
		width: 100%;
    } 
    article{
        width: 70%;
        /* margin: auto; */
        display: block;
        background-color: white;
        /* padding: 20px; */
        margin-left: 5%;
    }
    @media(max-width: 1041px){
        article{
            width: 70%;
        }
    }
    @media(max-width: 700px){
        article{
            width: 90%;
        }
        .sidebar{
          /* display: none !important; */
          position: static !important;
          width: 100% !important;
        }
    }
    #navbarNavDropdown{
        display: flex;
    }
    .rightnav{
        justify-content: right;
    }
    img{
        max-width: 100%;
    }
    img:hover{
      cursor:zoom-in;
    }
    li{
        list-style-type: disc;
    }
    .display-3{
        /* font-weight: 500; */
    }
    iframe{
        width: 100%;
        height: 56vh;
    }
	#commentbox{
		width: 100%;
	}
  .selection::selection{
    background-color: lightblue;
          color: darkblue;
  }
  .d-none{
    display: none !important;
  }
  #preloader{
    z-index: 300;
  }
  /* Preloader */
.preloaderarea{
    height: 100vh;
    align-items: center;
    position: fixed;
    top: 0;
    display: flex;
    margin: auto;
    background: white;
    width: 100%;
    z-index: 100;
}
.sidebar{
  width: 20%;
  /* height: 100vh; */
  position: absolute;
  top: 140px;
  right: 10px;
  /* border: 2px solid red; */
  border-radius: 20px;
  /* margin-bottom: 1000px !important; */
}
.mainheading{
  margin-left: 5%;
  margin-right: 5%;
}
.ptsans{
  font-family: font-family: 'PT Sans', sans-serif;
  /* font-weight: 800; */
}
.zindex100{
  z-index: 100;
}
.font25{
    font-size: 20px !important;
}
.thumbnail{
	/* border: 4px solid grey; */
}
.darkmode{
	position: fixed;
	bottom: 20px;
	right: 20px;
}
.darkbg{
	background-color: black;
}
.imgshadow{
	box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}
.bodybgdark{
  /* background-color: black; */
}
  </style>
  </head>
  <body  onload="preloaderSystem()" class="bodybgdark">
    <!-- Preloader -->
    <div class="preloaderarea d-flex justify-content-center" id="preloader">
            <div class="spinner-border pre-loader text-secondary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
  <header>
 
          <!--Navigation Bar-->
          <nav class="navbar navbar-expand-lg navbar-dark bg-dark ">
    <div class="container-fluid">
      <a class="navbar-brand" href="./">
      <img src="./images/my image.png" alt="" width="45" height="40" style="border: 2px solid white; border-radius: 50%;">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item" style="list-style: none;">
            <a class="nav-link active" href="index.php">Home</a>
          </li>
          <li class="nav-item" style="list-style: none;">
            <a class="nav-link active" href="#">About</a>
          </li>
          
          <li class="nav-item" style="list-style: none;">
            <a class="nav-link active" href="blog">Blog</a>
          </li>
        </ul>
        <form class="d-flex">
        <?php
          if($isLoggedIn){
              ?>
              <!-- <button style="background: none; border: none;"></button> -->
            <!-- <div class="dropdown"> -->
  <button style="background: none; border: none;" class="" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
  <svg style="color: #b2b2b2;height: 34px;margin-right: 14px;margin-top: 3px;width: 34px;" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-bell-fill" viewBox="0 0 16 16">
              <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zm.995-14.901a1 1 0 1 0-1.99 0A5.002 5.002 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901z"/>
            </svg>
  </button>
  <!-- <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
    <li><a class="dropdown-item" href="#">Action</a></li>
    <li><a class="dropdown-item" href="#">Another action</a></li>
    <li><a class="dropdown-item" href="#">Something else here</a></li>
  </ul>
</div> -->
<!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
  <div class="offcanvas-header">
    <h5 id="offcanvasRightLabel">Offcanvas right</h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    ...
  </div>
</div> -->

            <a href="./logout/logout.php" class="btn btn-outline-danger me-md-2">Log Out</a><?php
          }
          else{
              echo '<a href="./signin" class="btn btn-outline-success me-md-2">Sign In</a>
              <a href="./login" class="btn btn-outline-primary">Log In</a>';
          }
        ?>
          
        </form>
      </div>
    </div>
  </nav>
      </header>

      <!-- <div style="height: 120px;"></div> -->
	  <br><br><br>
      <div class="mainheading">
  </div>
  <article>
  <h1 class="display-3"><?php echo $final['title']; ?></h1><br>

  <img src="<?php echo $final['thumbnail']; ?>" alt="." style="width: 100%" class="thumbnail"><br><br><p><div class="maincontent">
  <?php echo $final['maincontent']; ?></div></p><br><br><br>
  <div class="sidebar bg-light d-flex flex-column p-3"><h5 align="center">---> Author <---</h5>
  <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
      <img src="<?php if($final['author'] != "Sagar MH"){ echo "./images/my image.png";}else{echo "https://i.postimg.cc/y8yWvk9x/Whats-App-Image-2021-06-27-at-9-44-03-PM.jpg";}?>" alt="" class="bi me-2" width="40" height="32" style="border: 2px solid black; border-radius: 50%;">&nbsp;
      <span class="fs-5"><?php echo $final['author']; ?></span><br>
      <!-- <small class="">Programmer</small> -->
    </a><br><hr>
    <div class="g-ytsubscribe" data-channelid="UC3_q6mqR12CRp3nUGsS_XVw" data-layout="full" data-count="default"></div>

    <hr>
     <p><span><?php echo $final['visits']; ?>K Views </span> &#183 <span>  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chat-left-dots-fill" viewBox="0 0 16 16">
<path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4.414a1 1 0 0 0-.707.293L.854 15.146A.5.5 0 0 1 0 14.793V2zm5 4a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
</svg>&nbsp;<?php 
	$result = mysqli_query($conn, "SELECT * FROM `comments` WHERE `blogurl` = '$blogId' ORDER BY `id` DESC") or die(mysqli_error($conn));
echo mysqli_num_rows($result);
?> </span><br><span><?php echo time_elapsed_string($final['created_at']); ?> </p>
    <hr>
    <h5 style="color: grey">Share</h5>
    <p>
    <a class="facebook" href="https://facebook.com/share.php?u=<?php echo $baseurl.$final['url']; ?>" target="_blank">
    <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
width="48" height="48"
viewBox="0 0 48 48"
style=" fill:#000000;"><linearGradient id="Ld6sqrtcxMyckEl6xeDdMa_uLWV5A9vXIPu_gr1" x1="9.993" x2="40.615" y1="9.993" y2="40.615" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#2aa4f4"></stop><stop offset="1" stop-color="#007ad9"></stop></linearGradient><path fill="url(#Ld6sqrtcxMyckEl6xeDdMa_uLWV5A9vXIPu_gr1)" d="M24,4C12.954,4,4,12.954,4,24s8.954,20,20,20s20-8.954,20-20S35.046,4,24,4z"></path><path fill="#fff" d="M26.707,29.301h5.176l0.813-5.258h-5.989v-2.874c0-2.184,0.714-4.121,2.757-4.121h3.283V12.46 c-0.577-0.078-1.797-0.248-4.102-0.248c-4.814,0-7.636,2.542-7.636,8.334v3.498H16.06v5.258h4.948v14.452 C21.988,43.9,22.981,44,24,44c0.921,0,1.82-0.084,2.707-0.204V29.301z"></path></svg>

    </a>
    <a href="http://twitter.com/share.php?text=<?php echo $final['title']; ?>&url=<?php echo $baseurl.$final['url']; ?>&hashtags=<?php echo $final['metakeywords']; ?>" class="twitter" target="_blank"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
width="48" height="48"
viewBox="0 0 172 172"
style=" fill:#000000;"><defs><linearGradient x1="37.05525" y1="29.78467" x2="146.19283" y2="138.92225" gradientUnits="userSpaceOnUse" id="color-1_5MQ0gPAYYx7a_gr1"><stop offset="0" stop-color="#2aa4f4"></stop><stop offset="1" stop-color="#007ad9"></stop></linearGradient></defs><g transform="translate(24.94,24.94) scale(0.71,0.71)"><g fill="none" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt" stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none" text-anchor="none" style="mix-blend-mode: normal"><path d="M0,172v-172h172v172z" fill="none" stroke="none"></path><g fill="url(#color-1_5MQ0gPAYYx7a_gr1)" stroke="none"><path d="M165.20958,39.48833c-5.55775,2.46175 -11.53475,4.10292 -17.84142,4.8805c6.41058,-3.8055 11.34483,-9.87567 13.65967,-17.0495c-5.9985,3.51525 -12.64558,6.09883 -19.7155,7.4605c-5.64733,-5.98417 -13.70267,-9.6965 -22.62517,-9.6965c-17.13908,0 -31.03525,13.77075 -31.03525,30.75217c0,2.40442 0.28308,4.74433 0.80983,7.01617c-25.78567,-1.29358 -48.65808,-13.55217 -63.95892,-32.15683c-2.6875,4.54725 -4.19967,9.8685 -4.19967,15.48717c0,10.67475 5.46458,20.07383 13.79942,25.61008c-5.08833,-0.15408 -9.87567,-1.5695 -14.06817,-3.84133c0,0.09317 0,0.22933 0,0.36192c0,14.91742 10.69983,27.34083 24.88267,30.16808c-2.59075,0.7095 -5.332,1.10367 -8.15567,1.10367c-2.00308,0 -3.956,-0.22575 -5.848,-0.56617c3.94883,12.1905 15.40475,21.10225 28.97842,21.36742c-10.621,8.2345 -23.99758,13.16517 -38.54233,13.16517c-2.51192,0 -4.97008,-0.14333 -7.39958,-0.43717c13.74925,8.70392 30.06417,13.803 47.5795,13.803c57.07175,0 88.29692,-46.86642 88.29692,-87.5265c0,-1.333 -0.043,-2.65883 -0.10392,-3.97033c6.09167,-4.30358 11.34125,-9.72875 15.48717,-15.9315"></path></g></g></g></svg></a>

<a href="http://linkedin.com/share.php?mini=true&url=<?php echo $baseurl.$final['url']; ?>" class="linkedin" target="_blank">
  <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
  width="48" height="48"
  viewBox="0 0 48 48"
  style=" fill:#000000;"><path fill="#0078d4" d="M42,37c0,2.762-2.238,5-5,5H11c-2.761,0-5-2.238-5-5V11c0-2.762,2.239-5,5-5h26c2.762,0,5,2.238,5,5	V37z"></path><path d="M30,37V26.901c0-1.689-0.819-2.698-2.192-2.698c-0.815,0-1.414,0.459-1.779,1.364	c-0.017,0.064-0.041,0.325-0.031,1.114L26,37h-7V18h7v1.061C27.022,18.356,28.275,18,29.738,18c4.547,0,7.261,3.093,7.261,8.274	L37,37H30z M11,37V18h3.457C12.454,18,11,16.528,11,14.499C11,12.472,12.478,11,14.514,11c2.012,0,3.445,1.431,3.486,3.479	C18,16.523,16.521,18,14.485,18H18v19H11z" opacity=".05"></path><path d="M30.5,36.5v-9.599c0-1.973-1.031-3.198-2.692-3.198c-1.295,0-1.935,0.912-2.243,1.677	c-0.082,0.199-0.071,0.989-0.067,1.326L25.5,36.5h-6v-18h6v1.638c0.795-0.823,2.075-1.638,4.238-1.638	c4.233,0,6.761,2.906,6.761,7.774L36.5,36.5H30.5z M11.5,36.5v-18h6v18H11.5z M14.457,17.5c-1.713,0-2.957-1.262-2.957-3.001	c0-1.738,1.268-2.999,3.014-2.999c1.724,0,2.951,1.229,2.986,2.989c0,1.749-1.268,3.011-3.015,3.011H14.457z" opacity=".07"></path><path fill="#fff" d="M12,19h5v17h-5V19z M14.485,17h-0.028C12.965,17,12,15.888,12,14.499C12,13.08,12.995,12,14.514,12	c1.521,0,2.458,1.08,2.486,2.499C17,15.887,16.035,17,14.485,17z M36,36h-5v-9.099c0-2.198-1.225-3.698-3.192-3.698	c-1.501,0-2.313,1.012-2.707,1.99C24.957,25.543,25,26.511,25,27v9h-5V19h5v2.616C25.721,20.5,26.85,19,29.738,19	c3.578,0,6.261,2.25,6.261,7.274L36,36L36,36z"></path></svg>
</a>
<a href="http://pinterest.com/pin/create/button/?url=<?php echo $baseurl.$final['url']; ?>" class="linkedin" target="_blank">
  <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
  width="48" height="48"
  viewBox="0 0 48 48"
  style=" fill:#000000;"><circle cx="24" cy="24" r="20" fill="#f55376"></circle><path fill="#fac8d5" d="M21.81,33.111c0.812,1.146,2.557,2.297,4.584,2.297c6.032,0,10.378-5.547,10.378-12.44 c0-6.607-5.392-11.551-12.33-11.551c-8.631,0-13.215,5.794-13.215,12.103c0,2.933,1.562,6.585,4.06,7.748 c0.379,0.176,0.582,0.099,0.669-0.267c0.066-0.278,0.404-1.636,0.555-2.268c0.049-0.202,0.025-0.376-0.139-0.574 c-0.826-1.002-1.488-2.845-1.488-4.564c0-4.411,3.34-8.679,9.031-8.679c4.913,0,8.354,3.348,8.354,8.137 c0,5.41-2.732,9.158-6.287,9.158c-1.963,0-3.433-1.623-2.962-3.614c0.564-2.378,1.656-4.943,1.656-6.659 c0-1.536-0.824-2.817-2.53-2.817c-2.007,0-3.619,2.076-3.619,4.857c0,1.528,0.661,3.346,1.403,5.08 C20.672,30.791,21.234,32.298,21.81,33.111z"></path><path fill="#fac8d5" d="M18.078,43.108c0.815-1.328,2.034-3.506,2.486-5.243c0.243-0.936,1.246-4.754,1.246-4.754 c0.74-2.525,0.74-2.525,1.211-4.515c0.564-2.378,1.656-4.943,1.656-6.659c0-1.536-0.824-2.817-2.53-2.817 c-2.007,0-3.619,2.076-3.619,4.857c0,1.771,0.598,2.969,0.598,2.969s-1.982,8.38-2.345,9.941c-0.402,1.727-0.244,4.16-0.069,5.743"></path><path fill="#fff" d="M24.677,21.936c0-1.536-0.824-2.817-2.531-2.817c-2.007,0-3.619,2.076-3.619,4.857 c0,0.885,0.226,1.869,0.556,2.876c0.024,0.055,0.042,0.093,0.042,0.093s-0.004,0.018-0.005,0.021 c0.233,0.694,0.514,1.398,0.809,2.09c0.742,1.734,1.304,3.241,1.88,4.054c0.74-2.525,0.74-2.525,1.211-4.515 C23.585,26.218,24.677,23.652,24.677,21.936z"></path></svg>
</a>
</p>
<hr>
    <h5 style="color: grey">Recommended Posts</h5>
    <ul class="nav nav-pills flex-column mb-auto">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY `id` DESC LIMIT 10");
    while($row = mysqli_fetch_array($result)){
      echo '
      <li style="list-style: none">
        <a href="'.$row['url'].'" class="nav-link ">
          '.$row['title'].'
        </a>
      </li>';
    }
      ?>
    </ul>
    <hr>
  <!-- <b class="fs-6">About Author :</b> -->
  <span></span>
  </div>
  <br><br><hr><br><br>
  <!-- <div class="recommendation">
  <h2 class="d-inline mx-3">Recommended Posts</h2><br><br>
  <?php
    // $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY `id` DESC LIMIT 3");
        // while($row = mysqli_fetch_array($result)){
        //     // echo "<div><a href='blog.php?id=". $row['id']. "' class=''>". $row['title'] ."</a>".$row['status']." <a href='admin.php?status=".$row['id']."' class='btn-secondary'>Toggle Active/Inactive</a> <a class='btn-primary' name='editbtn' href='edit.php?id=".$row['id']."'>Edit</a><a href='admin.php?del=". $row['id']. "' class='btn-danger'>Delete</a></div>";
        //   //   echo '<li class="list-group-item d-flex justify-content-between align-items-center"><a href="'.$row['url'].'" class="stretched-link" style="text-decoration: none;">
        //   //   '.$row['title'].'</a>
        //   // </li>
        //   // ';
        //   echo '
        //       <div class="col d-flex justify-content-center" ">
        //       <div class="card shadow-sm col-md-8 ">

        //           <div class="card-body">
        //               <h4 class="card-text"><a href="'.$row['url'].'" class="stretched-link"
        //                       style="text-decoration: none;">'.$row['title'].'</a>
        //               </h4>
        //           </div>
        //       </div>
        //   </div><br>
        //   ';
        // }
    ?>
	</div><br><br><hr><br> -->
	<!-- <div class="darkmode">
	<button class="btn btn-secondary" id="darkmodebtn">🌓</button>             -->

	</div>
  <div class="commentsection mx-3">
        
  <h2 class="d-inline ">Comments</h2><br><br>
  <?php 
  if($isLoggedIn){?>
		<form method="post" action="admin/commentbackend.php" class="input-group mb-3">
				<textarea type="text" name="comment" id="comment" value="" class="form-control" rows="1" placeholder="Add Comment as <?php echo $_SESSION['username']; ?>"></textarea>
				<input type="hidden" name="url" value="<?php echo $blogId; ?>">
				<button class="btn btn-outline-primary" name="commentsubmit" type="submit" id="button-addon2">Comment</button>
			</form method="post" action="admin/commetbackend.php">
<?php
  }else{
	  echo '
	  <input class="form-control" type="text" placeholder="Looks like you are not logged in. Please login to add comment " aria-label="Disabled input example" disabled> <br><a href="./signin" class="btn btn-sm btn-outline-success me-md-2">Sign In</a>
	  <a href="./login" class="btn btn-sm btn-outline-primary">Log In</a>
	  <br><br>';
  }

	?>
	<?php
	$result = mysqli_query($conn, "SELECT * FROM `comments` WHERE `blogurl` = '$blogId' ORDER BY `id` DESC") or die(mysqli_error($conn));
  if(mysqli_num_rows($result) > 0){
	while($row = mysqli_fetch_assoc($result)){
    echo '
		<div class="list-group">
		<li href="#" class="list-group-item list-group-item-action">
    <div class="d-flex w-100 justify-content-between">
      <h5 class="mb-1" style="color: blue;">'.$row['username'].'</h5>
      <small class="text-muted">'.time_elapsed_string($row['created_at']).'</small>
    </div>
    <p class="mb-1">'.$row['message'].'</p>';
    ?>
    <div class="post-info">
	    <!-- if user likes post, style button differently -->
      	<i style="color: grey;" <?php if (userLiked($row['id'])): ?>
      		  class="fa fa-thumbs-up like-btn" id="like-btn"
      	  <?php else: ?>
      		  class="fa fa-thumbs-o-up like-btn" id="like-btn"
      	  <?php endif ?>
      	  data-id="<?php echo $row['id']; ?>"></i>
      	<span class="likes"><?php echo getLikes($row['id']); ?></span>
      	
      	&nbsp;&nbsp;&nbsp;&nbsp;

	    <!-- if user dislikes post, style button differently -->
      	<i style="color: grey;" 
      	  <?php if (userDisliked($row['id'])): ?>
      		  class="fa fa-thumbs-down dislike-btn <?php if(!$isLoggedIn){echo'loggedout';}else{}?>"
      	  <?php else: ?>
      		  class="fa fa-thumbs-o-down dislike-btn <?php if(!$isLoggedIn){echo'loggedout';}else{}?>"
      	  <?php endif ?>
      	  data-id="<?php echo $row['id'] ?>"></i>
      	<span class="dislikes"><?php echo getDislikes($row['id']); ?></span>
        &nbsp;&nbsp;&nbsp;&nbsp;
        <?php if(!$isLoggedIn){echo '<small class="text-muted">Log In to Like or Dislike this Comment.</small>';}else{}?>
      </div>
    <?php
    if($isLoggedIn && $row['username'] == $_SESSION['username']){
      // echo '<form action="commentbackend.php" method="post"><input name="id" type="hidden" value"'.$row['id'].'"><input type="hidden" name="url" value="'. $blogId .'"> <button type="submit" name="deletebtn" class="btn btn-outline-danger me-md-2 btn-sm">Delete</button>';
    }else{}
    
    ?>

  </li>
		</div>
    <?php
	}
}else{
  echo '<small class="text-muted d-inline" align="center">No comments here. You are the first person to add comment here 😃</small>';
}
	?><br><br>
  </div>
  </article>
  <br><br><br>
  <footer class="footer mt-auto py-3 bg-dark" style="    position: absolute;
    bottom: 0px;
    width: 100%;">
    <div class="container">
      <span class="text-muted">Venugopal.rf.gd</span>
    </div>
  </footer>
  <script src="scripts.js"></script>











  <script>
    $('img').addClass('img-fluid');
    $('span').addClass("selection");
    $('p').addClass("selection");
    $('.maincontent p').addClass("font25");
    $('.maincontent li').addClass("font25");
    $('.maincontent b').addClass("font25");
    $('.maincontent u').addClass("font25");
    $('.maincontent i').addClass("font25");
    $('.maincontent span').addClass("font25");
    $('p').addClass("ptsans");
    $('span').addClass("ptsans");
    $('h1').addClass("selection");
    $('h2').addClass("selection");
    $('h3').addClass("selection");
    $('h4').addClass("selection");
    $('h5').addClass("selection");
    $('h6').addClass("selection");
    $('img').addClass("selection");
    $('li').addClass("selection");
    $('pre').addClass("selection");
    $('.maincontent img').addClass("imgshadow");
    $('b').addClass("selection");
	// $('#darkmodebtn').on('click', function(){
	// 	// console.log('dark mode clicked successfully :)')
	// 	$("article").addClass("dark-bg")
	// })

  //Script for Dark Mode
  $('#darkmodebtn').on('click', function(){
    $('nav').removeClass("navbar-dark bg-dark");
    $('nav').addClass("navbar-light bg-light");
    $('nav').removeClass("bg-dark");
    $('.sidebar').removeClass("bg-light");
    $('.sidebar').addClass("bg-dark");
  })
    
  </script>
  <script>var preloader = document.getElementById('preloader');

preloaderSystem = () => {        
    preloader.classList.add("d-none");
}</script>
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Notifications</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body"><ul>
      <?php 
      $sessionid = $_SESSION['id'];
      $sql = "SELECT * FROM `notification` WHERE `userid` = '$sessionid'";
      // $res = mysqli_query($conn, "SELECT * FROM `notification` WHERE `userid` = '$sessionid'") or die(mysqli_error($conn));
      // $sqlpost = 
      // if(mysqli_num_rows($res) > 0){
      //   while($row = mysqli_fetch_assoc($res)){
      //     $postidnotification = $row['postid'];
      //     // echo $postidnotification;
      //     $sql = mysqli_query($conn, "SELECT * from posts where id = '$postidnotification'");
      //     echo '
      // <li style="text-decoration: none; flex-flow: row;" class="list-group list-group-flush">';
      // while($row2 = mysqli_fetch_assoc($sql)){echo'
      
      //   <img src="'.$row2['thumbnail'].'" alt="" height="60" style="width: 20%;">&nbsp;
      // <div style="float: right; width: 76%;"><a class="stretched-link" href="'.$row2['url'].'">
      // <b>'.$row2['title'].'</b></a><br></div>
      //   </li><hr>';}}}?>
      No Notifications here.
        </ul>
      </div>
      <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div> -->
    </div>
  </div>
</div>
  </body>
  </html>