<?php
session_start();
if(!isset($_SESSION['loggedin'])){header("location: ./login.php");}
if($_SESSION['access'] = "subadmin" || $_SESSION['access'] = "user"){}
?>
<?php
include '../config/config.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $access = $_POST['access'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
	mysqli_query($conn, "INSERT INTO `website` (`username`, `email`, `password`, `access`) VALUES ('$username', '$email', '$password', '$access')") or die(mysqli_error($conn));
    header('location: index.php');
}
?>
<form action="" method="post">
    username <input type="text" name="username" id=""><br>
    email <input type="text" name="email" id=""><br>
    password <input type="text" name="password" id=""><br>
    access <input type="text" name="access" id=""><br>
    <button type="submit">Add User</button><br>
</form>