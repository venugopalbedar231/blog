<?php
include '../config/config.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    extract($_POST);
    $url = mysqli_real_escape_string($conn, $_POST["url"]);
    $title = mysqli_real_escape_string($conn, $_POST["title"]);
    $author = mysqli_real_escape_string($conn, $_POST["author"]);
    $thumbnail = mysqli_real_escape_string($conn, $_POST["thumbnail"]);
    $maincontent = mysqli_real_escape_string($conn, $_POST["maincontent"]);
    $meta_keywords = mysqli_real_escape_string($conn, $_POST["meta_keywords"]);
    $meta_desc = mysqli_real_escape_string($conn, $_POST["meta_desc"]);
    if(!empty($_POST["status"])){
        $statusActive = 'active';
    }
    else{
        $statusActive = 'inactive';
    }
    if(!empty($_POST["emailnotification"])){
        $result = mysqli_query($conn, "SELECT * FROM `website`") or die(mysqli_error($conn));
        while($row = mysqli_fetch_array($result)){
            $to_email = $row['email'];
            $subject = "New Post from Venugopal.rf.gd! - " . $title;
            $body = $title."\nHello ".$row['username']." 😀, ".$author." has posted a new Article on. \n http://venugopal.rf.gd/".$url;
            $headers = "From: venugopalbedarwebservice@gmail.com";
            mail($to_email, $subject, $body, $headers);
        }
    }
    else{
        $statusActive = 'inactive';
    }


    $sql = "INSERT INTO `posts`(`thumbnail`, `title`, `url`, `author`, `maincontent`, `status`, `metakeywords`, `metadesc`) VALUES ('$thumbnail','$title','$url', '$author', '$maincontent','$statusActive','$meta_keywords','$meta_desc');";
    if(mysqli_query($conn, $sql)){
        echo "Added successfully";
    }
    else{
        die(mysqli_error($conn));
    }
    mysqli_close($conn);
    header("location: index.php");
    // if($execute){
    //     echo "successful :)";
    // }
    // else{
    //     die(mysqli_error($conn));
    // }
    // echo $url;
    // echo $title;
    // echo $thumbnail;
    // echo $maincontent;
    // echo $meta_desc;
    // echo $meta_keywords;
    // echo $statusActive;
}
