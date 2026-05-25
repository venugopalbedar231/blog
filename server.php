<?php 
session_start();
// connect to database
include 'config/config.php';
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
	// die("You should be logged in to perform this action");
	// Get total number of likes for a particular post
}
else{
	// Get total number of likes for a particular post
	$user_id = $_SESSION['id'];
    // echo $user_id;


// if user clicks like or dislike button
if (isset($_POST['action'])) {
  $post_id = $_POST['post_id'];
  $action = $_POST['action'];
  switch ($action) {
  	case 'like':
         $sql="INSERT INTO `rating_info` (`user_id`, `post_id`, `rating_action`) VALUES ('$user_id', '$post_id', 'like') ON DUPLICATE KEY UPDATE rating_action='like'";
         break;
  	case 'dislike':
          $sql="INSERT INTO rating_info (user_id, post_id, rating_action) 
               VALUES ($user_id, $post_id, 'dislike') 
         	   ON DUPLICATE KEY UPDATE rating_action='dislike'";
         break;
  	case 'unlike':
	      $sql="DELETE FROM rating_info WHERE user_id=$user_id AND post_id='$post_id'";
	      break;
  	case 'undislike':
      	  $sql="DELETE FROM rating_info WHERE user_id=$user_id AND post_id='$post_id'";
      break;
  	default:
  		break;
  }

  // execute query to effect changes in the database ...
  mysqli_query($conn, $sql);
  echo getRating($post_id);
  exit(0);
}


$sql = "SELECT * FROM posts";
$result = mysqli_query($conn, $sql);
// fetch all posts from database
// return them as an associative array called $posts
$posts = mysqli_fetch_all($result, MYSQLI_ASSOC);
// echo $post_id;
// echo getRating(29);
}



function getLikes($id)
{
  global $conn;
  $id = mysqli_real_escape_string($conn, $id);
  $sql = "SELECT COUNT(*) FROM rating_info WHERE post_id = '$id' AND `rating_action`='like'";
  $rs = mysqli_query($conn, $sql);
  $result = mysqli_fetch_array($rs);
  return $result[0];
}

// Get total number of dislikes for a particular post
function getDislikes($id)
{
  global $conn;
  $id = mysqli_real_escape_string($conn, $id);
  $sql = "SELECT COUNT(*) FROM rating_info 
  		  WHERE post_id = '$id' AND rating_action='dislike'";
  $rs = mysqli_query($conn, $sql);
  $result = mysqli_fetch_array($rs);
  return $result[0];
}

// Get total number of likes and dislikes for a particular post
function getRating($id)
{
  global $conn;
  $id = mysqli_real_escape_string($conn, $id);
  $rating = array();
  $likes_query = "SELECT COUNT(*) FROM `rating_info` WHERE `post_id` = '$id' AND `rating_action`='like'";
  $dislikes_query = "SELECT COUNT(*) FROM rating_info WHERE post_id = '$id' AND rating_action='dislike'";
  $likes_rs = mysqli_query($conn, $likes_query) or die(mysqli_error($conn));
  $dislikes_rs = mysqli_query($conn, $dislikes_query) or die(mysqli_error($conn));
  $likes = mysqli_fetch_array($likes_rs) or die(mysqli_error($conn));
  $dislikes = mysqli_fetch_array($dislikes_rs) or die(mysqli_error($conn));
  $rating = [
  	'likes' => $likes[0],
  	'dislikes' => $dislikes[0]
  ];
  return json_encode($rating);
}
// Check if user already likes post or not
function userLiked($post_id)
{
  global $conn;
  global $user_id;
  $sql = "SELECT * FROM rating_info WHERE user_id='$user_id' 
  		  AND post_id='$post_id' AND rating_action='like'";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
  	return true;
  }else{
  	return false;
  }
}

// Check if user already dislikes post or not
function userDisliked($post_id)
{
  global $conn;
  global $user_id;
  $sql = "SELECT * FROM rating_info WHERE user_id='$user_id' 
  		  AND post_id=$post_id AND rating_action='dislike'";
  $result = mysqli_query($conn, $sql);
  if (mysqli_num_rows($result) > 0) {
  	return true;
  }else{
  	return false;
  }
}

// lets assume a user is logged in with id $user_id
$user_id = $_SESSION['id'];

if (!$conn) {
  die("Error connecting to database: " . mysqli_connect_error($conn));
  exit();
}