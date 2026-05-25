<?php
session_start();
include '../config/config.php';
$message = trim($_POST['text']);
$room = $_POST['room'];
$ip = $_POST['ip'];
if($message != ""){
    $sql = "INSERT INTO `messages` (`message`, `room`, `ip`) VALUES ('$message', '$room', '$ip');";
    mysqli_query($conn, $sql);
    mysqli_close($conn);
}
?>