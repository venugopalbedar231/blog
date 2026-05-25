<?php
session_start();
if(!isset($_SESSION['loggedin'])){header("location: ./login.php");}
if($_SESSION['access'] = "subadmin" || $_SESSION['access'] = "user"){}
include '../config/config.php';
?>
<?php
include '../config/config.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    extract($_POST);
    $id = strval($_GET['id']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $thumbnail = mysqli_real_escape_string($conn, $_POST['thumbnail']);
    $maincontent = mysqli_real_escape_string($conn, $_POST['maincontent']);
    $meta_keywords = mysqli_real_escape_string($conn, $_POST['meta_keywords']);
    $meta_desc = mysqli_real_escape_string($conn, $_POST['meta_desc']);
    $views = mysqli_real_escape_string($conn, $_POST['views']);
    if(!empty($_POST["status"])){
        $statusActive = 'active';
    }
    else{
        $statusActive = 'inactive';
    }
    // echo $_POST['maincontent'];
    $sql = "UPDATE `posts` SET `thumbnail` = '$thumbnail', `title` = '$title', `author` = '$author', `url` = '$url', `maincontent` = '$maincontent', `status` = '$statusActive', `metakeywords` = '$meta_keywords', `metadesc` = '$meta_desc', `visits` = '$views' WHERE `id` = '$id'";
    if(mysqli_query($conn, $sql)){
        echo "Added successfully";
    }
    else{
        // die(mysqli_error($conn));
        die($maincontent);
    }
    mysqli_close($conn);
    header("location: index.php");
}
