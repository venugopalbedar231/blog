<?php
$room = $_POST['room'];


if(strlen($room)>20 or strlen($room)<2)
{
    $message = "Please choose a name between 2 to 20 characters";

    echo '<script language="javascript">';
    echo 'alert("'.$message.'") ;';
    echo 'window.location="../chat/";';
    echo '</script>';
}

else if(!ctype_alnum($room)) 
{
    $message = "Please choose a room name which as either alphabets or numbers";
    echo '<script language="javascript">';
    echo 'alert("'.$message.'");';
    echo 'window.location="../chat/";';
    echo '</script>';
    
}
else
{
    include '../config/config.php';
}
// Check if room already exists
$sql = "SELECT * FROM `rooms` WHERE roomname = '$room'";
$result = mysqli_query($conn, $sql);
if($result)
{
    if(mysqli_num_rows($result) > 0)
    {
        $message = "Please choose a different room name as this roomname is taken by others already";
        echo '<script language="javascript">';
        echo 'alert("'.$message.'");';
        echo 'window.location="../chat/";';
        echo '</script>';
    }
    else
    {
        $sql = "INSERT INTO `rooms` (`roomname`, `created_at`) VALUES ('$room', current_timestamp());";
        if(mysqli_query($conn, $sql))
        {
            $message = "Congratulations! your room is ready and you can chat now";
            echo '<script language="javascript">';
            echo 'alert("'.$message.'");';
            echo 'window.location="../chat/rooms.php?roomname=' .$room. '";';
            echo '</script>';
        }
        else
        {
            $message = "Error while creating your room :( Try again";
            echo '<script language="javascript">';
            echo 'alert('.$message.');';
            echo 'window.location="../chat/";';
            echo '</script>';
        }
    }
}
else
{
    echo 'Error : '. mysqli_error($conn);
}
// echo 'this is claim.php';
?>