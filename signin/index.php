<?php
// error_reporting(E_ERROR | E_PARSE);//This line is used to remove the warnings from the page
require_once "../config/config.php";

session_start();
// echo $_SESSION['redirectedurl'];
// Check if the user is already logged in or not
// if(isset($_SESSION['username'])){
//     header("location: ../home");
//     exit;
// }

// $username = $email = $password = $confirm_password = "";
// $username_err = $email_err = $password_err = $confirm_password_err = "";
// if($_SERVER['REQUEST_METHOD'] == "POST"){
//     if(empty(trim($_POST["username"]))){
//         $username_err = "Username cannot be empty";
//     }
//     else{
//     $sql = "SELECT id FROM website WHERE username = ? AND email = ?";
//     $stmt = mysqli_prepare($conn, $sql);
//     if($stmt){
//         // Set the value of param username
        
//         mysqli_stmt_bind_param($stmt, "ss", $param_username, $param_email);

//         $param_username = trim($_POST['username']);
//         $param_email = trim($_POST['email']);
        
//         // Try to execute this statement
//         if(mysqli_stmt_execute($stmt)){
//             mysqli_stmt_store_result($stmt);
//             if(mysqli_stmt_num_rows($stmt) == 1){
//                 $username_err = "This username or email is already taken. Try using other username";
//             }
            
//             else{
//                 $username = trim($_POST['username']);
//                 $email = trim($_POST['email']);
//             }
//         }
//         else{
//             echo "Something went wrong";
//         }
//     }
// }
//     mysqli_stmt_close($stmt);

// // Check for password
// // Check if password is empty
// if(empty(trim($_POST["password"]))){
//     $password_err = "Password cannot be empty";
// }
// elseif(strlen(trim($_POST['password']))<5){
//     $password_err = "Password cannot be less than five characters";
// }

// else{
//     $password = trim($_POST['password']);
// }

// // Check for confirm password feild
// if(trim($_POST["password"]) != trim($_POST["confirm_password"])){
//     $confrim_password_err = "Password should match";
// }

// // If there were no error insert the data into our mysql database
// if(empty($username_err) && empty($password_err) && empty($confirm_password_err)){
//     $sql = "INSERT INTO website (username, email, password) VALUES (?, ?, ?)";
//     $stmt = mysqli_prepare($conn, $sql);
//     if($stmt){
//         mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_password);

//         // Set these parameter
//         $param_username = $username;
//         $param_email = $email;
//         $param_password = password_hash($password, PASSWORD_DEFAULT);
//         // $param_access = "user";

//         //Try to execute the query
//         if(mysqli_stmt_execute($stmt)){
            

//             // $to_email = $param_email;
//             // $subject = "Welcome to venugopalbedar.ga";
//             // $body = "Hello ".$param_username.", You are successful in creating your account.\nNow you can login and explore my website\n\n\n Thank You!";
//             // $headers = "From: venugopalbedarwebservice@gmail.com";

//             // if (mail($to_email, $subject, $body, $headers)) {
//                 session_start();
//                 $_SESSION['username'] = $username;
//                 $_SESSION['id'] = $id;
//                 $_SESSION['loggedin'] = true;
//                 $_SESSION['access'] = "user";
//                 // if($_SESSION['redirectedurl'] == ""){
//                 //     header("location: ../home");
//                 // }
//                 // else{
//                 // }
//                 header("location: ../home");

//             // } else {
//             //     $email_err = "Please enter a valid email or check your connection";
//             // }
            
//         }
//         else{
//             echo "Something went wrong... Cannot redirect to login page";
//         }
//     }
//     // mysqli_stmt_close($stmt);
// }
// }
// mysqli_stmt_close($conn);
?>
<?php
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username_err = $err =  "";
    $access = "user";
    if(empty($username) || empty($password) || empty($email)){
        $err = "Please fill out all the feilds. Don't leave anything blank";
    }
    else{
        $err = "";
        $result1 = mysqli_query($conn, "SELECT * FROM `website` WHERE `username` = '$username'") or die(mysqli_error($conn));
        $result2 = mysqli_query($conn, "SELECT * FROM `website` WHERE `email` = '$email'") or die(mysqli_error($conn));
        if(mysqli_num_rows($result1) > 0){
            $err = "This username is already taken. Please try another.";
        }
        elseif(mysqli_num_rows($result2) > 0){
            $err = "This email is already taken. Please try another.";
        }
        else{
            $err = "";
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $result3 = mysqli_query($conn, "INSERT INTO `website` SET `username` = '$username', `email` = '$email', `password` = '$hashed_password', `access` = '$access'") or die(mysqli_error($conn));
            $id = mysqli_query($conn, "SELECT `id` FROM `website` WHERE `username` = '$username'") or die(mysqli_error($conn));
            $_SESSION['username'] = $username;
            $_SESSION['id'] = $id;
            $_SESSION['loggedin'] = true;
            $_SESSION['access'] = "user";
            header("location: ../home");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Venugopal Bedar</title>
    <link rel="stylesheet" href="signin.css">
    <!-- <script src="https://kit.fontawesome.com/a076d05399.js"></script> -->
    <!-- Google Fonts 1 -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&display=swap" rel="stylesheet">

    <!-- Google Fonts 2 -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Archivo&family=Fredoka+One&family=Tajawal&display=swap"
        rel="stylesheet">

    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="../images/my image.png">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

        <!-- Linking Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js" integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous"></script>


    <!-- Linking JS File -->
    <script src="signin.js"></script>

<style>
    body {
        background: url(https://source.unsplash.com/1600x900/?nature,water);
        background-size: cover;
        background-repeat: no-repeat;
        height: 120vh;
        width: 100%;
    }

    .container {
        /* border: 2px solid black; */
        display: flex;
        flex-direction: column;
        width: 50%;
        margin: auto;
        box-shadow: rgba(0, 0, 0, 0.2) 11px 11px 73px 47px, rgba(0, 0, 0, 0.19) 45px 53px 20px 0px;
        margin-top: 0px;
    }

    @media (max-width: 858px) {
        .container {
            width: 90%;
        }

        .transperent {
            width: 90%;
        }
    }

    .container img {
        width: 100px;
        margin: auto;
        margin-top: 40px;
        margin-bottom: 0;
        border: 4px solid rgb(255, 255, 255);
        border-radius: 2020px;
    }

    .container h1 {
        text-align: center;
        margin-top: 10px;
    }

    .container h2 {
        text-align: center;
        margin-top: 10px;
    }

    .transperent {
        position: absolute;
        background-color: rgb(255, 255, 255);
        height: 667px;
        z-index: -1;
        width: 50%;
        opacity: 0.6;
    }

    .inputs {
        display: inline-block;
        width: 94%;
        padding: 2px;
        margin: 7px;
        margin-top: 6px;
        border-radius: 4px;
        border: 2px solid rgb(0, 0, 0);
        background: none;
        padding-top: 10px;
        padding-bottom: 10px;
        font-size: 16px;
    }

    .small {
        top: 10px;
        text-align: center;
        font-size: 19px;
    }

    form {
        margin: auto;
        width: 100%;
        align-items: center;
    }

    input::placeholder {
        color: aliceblue;
    }

    /* button:hover {
    background: linear-gradient(45deg, #ff5050, #c291d8);
    transition: 0.5s;
    } */

    button:visited {
        border: none;
    }

    svg {
        display: block;
        margin: auto;
    }

    @media (max-width: 665px) {
        .container {
            width: 75%;
        }

        .transperent {
            width: 75%;
        }
    }
</style>
</head>

<body>

    <!--Navigation Bar-->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../"><img src="../images/my image.png" alt="venu" style="height: 44px;
    border: 2px solid white;
    border-radius: 50%;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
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
                </ul>
            </div>
            <button type="button" class="btn btn-outline-success" style="margin-right: 12px"
                onclick="window.location='../signin';">Sign In</button>
            <button type="button" class="btn btn-outline-primary" onclick="window.location='../login';">Log In</button>
        </div>
    </nav>
    <div class="container">
        <div class="transperent"></div>
        <img src="../images/my image.png" alt="">
        <h1>Create Account</h1>
        <h2>VENUGOPAL BEDAR</h2>

        <?php
        if(!empty($err)){
        echo '<div class="alert alert-danger alert-danger fade show">';
            echo $err;
        echo '    <button style="float: right;  " type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';
        }
        ?>
        <form action="" method="post">
            <br><br>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill"
                viewBox="0 0 16 16">
                <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
            </svg>
            <input autocomplete="off" type="text" name="username" id="username" placeholder="Enter your username"
                class="inputs username" required value = "" maxlength = "15" minlength = "3">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-envelope-open-fill" viewBox="0 0 16 16">
                <path
                    d="M8.941.435a2 2 0 0 0-1.882 0l-6 3.2A2 2 0 0 0 0 5.4v.313l6.709 3.933L8 8.928l1.291.717L16 5.715V5.4a2 2 0 0 0-1.059-1.765l-6-3.2zM16 6.873l-5.693 3.337L16 13.372v-6.5zm-.059 7.611L8 10.072.059 14.484A2 2 0 0 0 2 16h12a2 2 0 0 0 1.941-1.516zM0 13.373l5.693-3.163L0 6.873v6.5z" />
            </svg>
            <input autocomplete="off" type="email" name="email" id="email" placeholder="Enter your email"
                class="inputs email" required value = "" minlength = "4">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lock-fill"
                viewBox="0 0 16 16">
                <path
                    d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z" />
            </svg>
            <input autocomplete="off" autocomplete="off" type="password" name="password" id="password" onchange="validatePassword()"
                placeholder="Enter your password" class="inputs password" required value = "" maxlength = "20" minlength = "3">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                <path
                    d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
            </svg>
            <input autocomplete="off" type="password" name="confirm_password" id="confirm_password" onchange="validatePassword()"
                placeholder="Confirm Password" class="inputs confirm_password password" required value = "" maxlength = "20" minlength = "3">
                <button id="show_hide_password_button">
                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                class="bi bi-eye-fill" viewBox="0 0 16 16">
                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z" />
                                <path
                                    d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" />
                            </svg> -->
                            Show
                            </button>
            <br><br>
            <button type="submit" class="btn btn-success" style="margin: auto; text-align: center;display: flex;"
                align="center">Create Account</button>
            <br>
            <div class="small">
                <small>Already have an account? <a href="../login/">Login Now</a></small>
            </div>
        </form>
    </div>


</body>
<script src="../common/jquery-3.5.1.min.js"></script>
<script type="text/javascript">
    window.onload = function(){
    var username = document.getElementsByClassName("username");
    var email = document.getElementsByClassName("email");
    var password = document.getElementsByClassName("password");
    var confirm_password = document.getElementsByClassName("confirm_password");
    console.log(username)

    password.onchange = validatePassword;
    confirm_password.onkeyup = validatePassword;

    function validatePassword(){
        if(password.value != confirm_password.value) {
        confirm_password.setCustomValidity("Passwords Don't Match");
        } else {
        confirm_password.setCustomValidity('');
        }
    }
    $(document).ready(function() {
        $("#show_hide_password_button").on('click', function(e) {
            e.preventDefault();
            if ($('.password').attr("type") == "text") {
                $('.password').attr('type', 'password');
                $('#show_hide_password_button').html('Show');
            } else if ($('.password').attr("type") == "password") {
                $('.password').attr('type', 'text');
                $('#show_hide_password_button').html('Hide');
            }
        });
    });

}
</script>

</html>