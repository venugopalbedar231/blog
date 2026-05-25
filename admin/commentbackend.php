<?php
session_start();
include '../config/config.php';
if(isset($_POST['commentsubmit'])){
    $comment = $_POST['comment'];
    $url = $_POST['url'];
    $username = $_SESSION['username'];
    $sql = "INSERT INTO `comments` (`message`, `username`, `blogurl`) VALUES ('$comment', '$username', '$url')";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    // echo $username;
    header("location: ../". $url);
}
elseif(isset($_POST['deletebtn'])){
    echo "delete pressed";
    $id = $_POST['id'];
    $sql = "DELETE FROM `comments` WHERE `id` = '$id'";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
    $url = $_POST['url'];
    header("location: ../". $url);
    
}
else{
    echo "you have nothing to do here.";
}