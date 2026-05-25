<?php
session_start();
if(isset($_SESSION['username'])){
    echo "<script> alert('You need to login first to join the chat') </script>')";
    // header("location: ../login");
    // exit;
}
?>
<?php
// Get parameters
$roomname = $_GET['roomname'];
//connecting to the database
include '../config/config.php';

//Execute sql to check whether room exists
$sql = "SELECT * FROM `rooms` WHERE roomname = '$roomname'";
$result = mysqli_query($conn, $sql);
if($result)
{
    //Check if room exists
    if(mysqli_num_rows($result) == 0)
    {
        $message = "This room does not exist :(";
        echo '<script language="javascript">';
        echo 'alert('.$message.');';
        echo 'window.location="http://localhost/webiste/chat/";';
        echo '</script>';
    }
    else{

    }
}
else
{
    echo 'Error : '. mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <!-- title -->
    <title><?php echo $roomname ?> - Chat Messages</title>

    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="../images/my image.png">

    <!-- Linking navbar css -->
    <link rel="stylesheet" href="../common/navbar.css">
    <!-- Linking Fontawesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<style>
    body{
      overflow: hidden;
      background: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSxBwjF37Lyw1w0WeD8mIxIp6LcdJyQnMI3CQ&usqp=CAU");
      background-repeat: no-repeat;
      background-size: 100% 100vh;
      margin: 0;
      padding: 0;
    }
    p{
      margin: 0;
      padding: 0;
    }
    .bottomsection {
        position: fixed;
        padding: 10px;
        bottom: 0px;
        width: 100%;
        background-color: #1e2428;
    }

    .topsection {
        position: fixed;
        width: 100%;
        top: 0;
        background-color: #1e2428;
        height: 60px;
    }

    .topsection h2 {
        color: white;
        display: inline;
        margin-left: 15px;
    }

    #usermessage {
        width: 80%;
        border-radius: 20px;
        outline: none;
        border: none;
        margin-top: 1px;
        background-color: #33383b;
        padding: 10px;
        padding-left: 20px;
        color: white;
    }

    #usermessage::placeholder {
        color: #7e8183;
    }

    #submitmessage {
        border: none;
        outline: none;
        background: none;
        border-radius: 50%;
        padding: 10px;
        float: right;
      }
      
      #submitmessage:hover {
        background-color: #c2c2c2;
      }
      
      .sendicon {
        color: #858585;
      }
      
      .msgscreen {
        height: 608px;
        margin-top: 58px;
        overflow-x: hidden;
        top: 50px;
        padding-left: 10%;
        padding-right: 10%;
      }
      .msgcontainer {
          padding: 5px 10px;
          border-radius: 20px;
          background-color: white;
          margin-bottom: 8px;
          width: fit-content;
          font-size: 17px;
          /* float: left; */
          /* display: block !important; */
          /* flex: 2; */
          max-width: 80%;
          clear: both;
          height: fit-content;
          overflow: auto;
      }
      .bordermanage{
        border: 2px solid red;
        width: 100%;
      }
      .float-right{
        float: right;
        clear: both;
        background-color: rgb(232, 255, 194);

      }
      .youCss{
        color: #6b6bff !important;
      }
    .username{
      font-weight: 800;
      color: palevioletred;
    }
    .time{
      font-size: 12px;
      /* float: right; */
      font-weight: 50;
      float: right; 
    }
    .realmessage{
      margin-bottom: 0 !important;
      font-weight: 700;
    }
    .topleftimg {
        display: inline;
    }

    .topleftimg img {
        height: 42px;
        border: 2px solid #797979;
        border-radius: 50%;
        background: #797979;
        margin-left: 15px;
    }

    .shareicon {
        color: white;
    }



    .sharewindow {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        padding-top: 100px;
        /* Location of the box */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    .share-modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }

    /* The Close Button */
    .share-close {
        color: #aaaaaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .share-close:hover,
    .share-close:focus {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }



</style>
</head>

<body>
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script> -->
    <script src="../common/jquery-3.5.1.min.js"></script>


    <div>
        <nav class="menu" style="z-index: 100;">
            <ul>
                <li><a href="../">Home</a></li>
                <li><a href="#">About Me</a></li>
                <li><a href="#">Contact Me</a></li>
                <li><a href="../chat">Join Discussion</a></li>
                <li><a href="#">Explore</a></li>
            </ul>
        </nav>
        <button class="hamburger" style="z-index: 9;background: #1e2428;top: 10px;">
            <span class="line" style="background: white"></span>
            <span class="line" style="background: white"></span>
            <span class="line" style="background: white"></span>
        </button>
    </div>










    <div class="topsection">
        <div class="topleftimg"><a href="../loggedin/loggedin.php"><img src="../images/my image.png" alt="."></a></div>
        <h2><?php echo $roomname; ?></h2>
        <button class="share">
            <svg class="shareicon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                <path fill="currentColor"
                    d="M14.278 4.813c0-.723.873-1.085 1.383-.574l6.045 6.051a.81.81 0 0 1 0 1.146l-6.045 6.051a.81.81 0 0 1-1.383-.574v-2.732c-5.096 0-8.829 1.455-11.604 4.611-.246.279-.702.042-.602-.316 1.43-5.173 4.925-10.004 12.206-11.045V4.813z">
                </path>
            </svg>
        </button>




    </div>
    <!-- <h1 align="center">Welcome to <?php //echo $roomname; ?> Discussion</h1> -->
    <div class="msgscreen">

    </div>
    <div class="bottomsection">

        <input type="text" name="usermessage" id="usermessage" placeholder="Type a Message">
        <button name="submitmessage" id="submitmessage"><svg class="sendicon" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24" width="24" height="24">
                <path fill="currentColor"
                    d="M1.101 21.757L23.8 12.028 1.101 2.3l.011 7.912 13.623 1.816-13.623 1.817-.011 7.912z"></path>
            </svg></button>
    </div>




    <!-- The Modal -->
    <div id="sharewindow" class="sharewindow">

        <!-- Modal content -->
        <div class="share-modal-content">
            <span class="share-close">&times;</span>
            <p>Some text in the Modal..</p>
        </div>

    </div>




<script type="text/javascript">
    //Check for new messages for each second
    setInterval(runFunction, 1000);
    // runFunction();

    function runFunction() {
        $.post("htcont.php", {
                room: '<?php echo $roomname;  ?>'
            },
            function(data, status) {
                document.getElementsByClassName("msgscreen")[0].innerHTML = data;
            }
        )
    }


    var input = document.getElementById("usermessage");
    input.addEventListener("keyup", function(event) {
        event.preventDefault();
        if (event.keyCode === 13) {
            event.preventDefault();
            $("#submitmessage").click();
        }
    });


    $("#submitmessage").click(function() {
        var clientmsg = $("#usermessage").val();
        $.post("postmsg.php", {
                text: clientmsg,
                room: '<?php echo $roomname; ?>',
                ip: '<?php echo $_SESSION['username']; ?>'
            },
            function(data, status) {
                document.getElementsByClassName('msgscreen')[0].innerHTML = data;
            });
        $('#usermessage').val("");
        return false;

    });








    //Navbar

    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    hamburger.addEventListener('click', () => {
        toggleClasses();
    });


    function toggleClasses() {
        hamburger.classList.toggle('open');
        menu.classList.toggle('open');
    }

    setTimeout(toggleClasses, 1500);
    setTimeout(toggleClasses, 1500);



    // Share model
    // Get the modal
    var modal = document.getElementById("sharewindow");

    // Get the button that opens the modal
    var btn = document.getElementById("shareicon");

    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("share-close")[0];

    // When the user clicks the button, open the modal 
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
</body>

</html>
<!-- <?php //echo $_SERVER['REMOTE_ADDR']; ?> -->