<?php
/*
This file contains database configuration assuming you are running mysql using user "root" and password ""
*/

// $conn = mysqli_connect('sql310.epizy.com', 'epiz_27958662','V5XjGpYOeBf','epiz_27958662_website');
// if (!$conn) {
// 	die("Database Connection Failed :(    ".mysqli_connect_error());
// }


// Other way of connecting to the database

define('DB_SERVER', 'sql310.epizy.com');
define('DB_USERNAME', 'epiz_27958662');
define('DB_PASSWORD', 'V5XjGpYOeBf');
define('DB_NAME', 'epiz_27958662_website');

// Try connecting to the Database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

//Check the connection
if($conn == false){
    die('Error: Cannot connect to the database');
}
?>
