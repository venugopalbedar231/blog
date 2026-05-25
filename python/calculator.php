<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator - Python Projects - Venugopal Bedar</title>
    <script src="../common/prism.js"></script>
    <link rel="stylesheet" href="../common/prism.css">

    <!-- Linking Javascript -->
    <!-- <script src="navbar.js" type="text/javascript"></script> -->
    <style>
                /* Nav styles */
        
                .menu ul {
            display: flex;
            justify-content: center;
            align-items: center;
            list-style-type: none;
            padding: 0;
            margin: 0;
            position: fixed;
            top: -100vh;
            left: 0;
            width: 100vw;
        }
        
        .menu li {
            background-image: linear-gradient(60deg, #29323c 0%, #485563 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform .3s ease-in-out;
            height: 100vh;
            width: 20vw;
        }
        
        .menu li a {
            color: #fff;
            letter-spacing: 2px;
            text-decoration: none;
            text-transform: uppercase;
        }
        
        .menu li a:hover {
            text-decoration: underline;
        }
        
        .menu li:nth-of-type(2) {
            transition-delay: .025s;
        }
        
        .menu li:nth-of-type(3) {
            transition-delay: .05s;
        }
        
        .menu li:nth-of-type(4) {
            transition-delay: .075s;
        }
        
        .menu li:nth-of-type(5) {
            transition-delay: .1s;
        }
        
        .menu.open li {
            transform: translateY(100vh);
        }
        
        @media (max-width: 768px) {
            .menu ul {
                flex-direction: column;
                top: 0;
                left: -100vw;
            }
            .menu li {
                height: 20vh;
                width: 100vw;
            }
            .menu.open li {
                transform: translateX(100vw);
            }
        }
        /* Hamburger menu */
        
        .hamburger {
            background-color: #fff;
            border-radius: 50%;
            position: fixed;
            top: 20px;
            right: 20px;
            border: 0;
            cursor: pointer;
            width: 40px;
            height: 40px;
        }
        
        .hamburger:focus {
            outline: 0;
        }
        
        .hamburger .line {
            background-color: #000;
            display: block;
            margin: 4px auto;
            height: 2px;
            width: 20px;
            transition: all .1s ease-in;
        }
        
        .hamburger.open .line:nth-child(1) {
            transform: translateY(6px) rotate(45deg);
        }
        
        .hamburger.open .line:nth-child(2) {
            opacity: 0;
        }
        
        .hamburger.open .line:nth-child(3) {
            transform: translateY(-6px) rotate(-45deg);
        }

        .main{
            /* padding-left: 15%; */
            margin-left: 15%;
        }
        .language-python{
            overflow-y: scroll;
            height: 80vh
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div style="z-index: 100;">
        <nav class="menu" style="z-index: 100;">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Me</a></li>
                <li><a href="#">Contact Me</a></li>
                <li><a href="#">Join Discussion</a></li>
                <li><a href="#">Explore</a></li>
            </ul>
        </nav>
        <button class="hamburger">
		<span class="line"></span>
		<span class="line"></span>
		<span class="line"></span>
	</button>
    </div>


<?php
include '../common/formatter.html';
include '../common/sidebar.html';
include '../common/darkmode.html';
?>
<div class="sidebar">
    <div class="sidebar-heading">
        <h1>Python Projects</h1>
    </div>
        <div class="sidebar-link selected">
            <div class="text" onclick="location.href = './desktop_assistant.php';">Desktop Assistant</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './bird_game.php';">Bird Game</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './snake_game.php';">Snake Game</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './minecraft.php';">Minecraft</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './face_detector.php';">Face Detector</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './typing_test.php';">Typing Test</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './browser.php';">Own Browser</div>
        </div>
        <div class="sidebar-link">
            <div class="text" onclick="location.href = './calculator.php';">Calculator</div>
        </div>
    </div>



<div class="main">
            <h1>Calculator in Python</h1>
            <!-- <h2>What is Snake Game?</h2> -->
            <p>Today we are going to create a simple calculator using python. It is calculator which does all the four basic operations. <br>
            <!-- <p>And today we are going to make the same game using python programming language. We are going to use a python module named Pygame. Pygame provides us many features that are used in making games. </p> -->
            <br><br>
            <!-- <h2>Required python modules</h2>
            <p>You can downlaod python modules using the command <b>pip install (modulename)</b></p>
            <br>
            <p>Here are the modules which you need to download and import in your code.</p> -->
            <!-- <pre class="language-js">
    <code>pip install pygame</code>
</pre> -->
            
            <br><br>
            <h2>Here is the complete code</h2>
            <pre><code class="language-python">num1 = float(input("Enter the First number: "));
op = input("Enter the Operator: ");
num2 = float(input("Enter the Second number: "));

if op == "+":
    print(num1+num2)
if op == "-":
    print(num1-num2)
if op == "*":
    print(num1*num2)
if op == "/":
    print(num1/num2) </code>
</pre>
        </div>

<?php
// include '../comment/comment.php';
?>
        </body>

<Script>
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    hamburger.addEventListener('click', () => {
        toggleClasses();
    });


    function toggleClasses() {
        hamburger.classList.toggle('open');
        menu.classList.toggle('open');
    }

    // setTimeout(toggleClasses, 150);
    // setTimeout(toggleClasses, 1500);
</Script>

</html>