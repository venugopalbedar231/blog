<?php
session_start();
$room = $_POST['room'];
//connecting to the database
include '../config/config.php';
$sql = "SELECT message, created_at, ip, sno FROM messages WHERE room = '$room'";
$res = "";
$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result)>0){
    while ($row = mysqli_fetch_assoc($result)) {
        $floatRight = "";
        $name = "";
        $youCss = "";
        if($row['ip'] != $_SESSION['username']){
            $floatRight = "";
            $name = $row['ip'];
            $youCss = "";
        }
        else{
            $floatRight = "float-right";
            $name = "You";
            $youCss = "youCss";
        }
        $res = $res . "<div class'bordermanage'><div class='msgcontainer ".$floatRight."'><span class='username ".$youCss."'>";
        $res = $res . $row['ip'] . "</span><p class'realmessage'>" . $row['message'];
        $res = $res . "</p> <p class='time'>". substr($row['created_at'], 11, 5) . "</p> </div></div>";
    }
}
echo $res;
?>