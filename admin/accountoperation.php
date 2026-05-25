<?php
session_start();
if(!isset($_SESSION['loggedin'])){header("location: ./login.php");}
if($_SESSION['access'] = "subadmin" || $_SESSION['access'] = "user"){}
?>
<?php
include '../config/config.php'; 
if(isset($_GET['del']) && $_GET['del'] != ""){
	$deleteid = $_GET['del'];
	mysqli_query($conn, "DELETE FROM website WHERE `id` = $deleteid");
    header('location: index.php');
}
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $access = $_POST['access'];
    $editid = $_GET['edit'];
	mysqli_query($conn, "UPDATE `website` SET access='$access' WHERE `id` = $editid");
    header('location: index.php');
}
if(isset($_GET['edit']) && $_GET['edit'] != ""){
    echo '<form action="" method="post"> Access<input name="access" type="text"><button type="submit">Edit</button></form>';
}