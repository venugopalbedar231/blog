<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desktop Assistant - Python Projects - Venugopal Bedar</title>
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
            <h1>Face Detector</h1>
            <h2>What is Face Detector?</h2>
            <p> You might have seen in camera of your mobile phone which identifies your face and makes a square box around it. <br>
            <p>And today we are going to make the same system using python programming language.</p>
            <br><br>
            <h2>Required python modules</h2>
            <p>You can downlaod python modules using the command <b>pip install (modulename)</b></p>
            <br>
            <p>Here are the modules which you need to download and import in your code.</p>
            <pre class="language-js">
    <code>pip install cv2</code>
</pre>
            <pre class="language-js">
    <code>pip install numpy</code>
</pre>
            <
            <br><br>
            <h2>Here is the complete code</h2>
            <pre><code class="language-python">
            # It helps in identifying the faces 
import cv2, sys, numpy, os 
size = 4
haar_file = 'haarcascade_frontalface_default.xml'
datasets = 'datasets'

# Part 1: Create fisherRecognizer 
print('Recognizing Face Please Be in sufficient Lights...') 

# Create a list of images and a list of corresponding names 
(images, lables, names, id) = ([], [], {}, 0) 
for (subdirs, dirs, files) in os.walk(datasets): 
	for subdir in dirs: 
		names[id] = subdir 
		subjectpath = os.path.join(datasets, subdir) 
		for filename in os.listdir(subjectpath): 
			path = subjectpath + '/' + filename 
			lable = id
			images.append(cv2.imread(path, 0)) 
			lables.append(int(lable)) 
		id += 1
(width, height) = (130, 100) 

# Create a Numpy array from the two lists above 
(images, lables) = [numpy.array(lis) for lis in [images, lables]] 

# OpenCV trains a model from the images 
# NOTE FOR OpenCV2: remove '.face' 
model = cv2.face.LBPHFaceRecognizer_create() 
model.train(images, lables) 

# Part 2: Use fisherRecognizer on camera stream 
face_cascade = cv2.CascadeClassifier(haar_file) 
webcam = cv2.VideoCapture(0) 
while True: 
	(_, im) = webcam.read() 
	gray = cv2.cvtColor(im, cv2.COLOR_BGR2GRAY) 
	faces = face_cascade.detectMultiScale(gray, 1.3, 5) 
	for (x, y, w, h) in faces: 
		cv2.rectangle(im, (x, y), (x + w, y + h), (255, 0, 0), 2) 
		face = gray[y:y + h, x:x + w] 
		face_resize = cv2.resize(face, (width, height)) 
		# Try to recognize the face 
		prediction = model.predict(face_resize) 
		cv2.rectangle(im, (x, y), (x + w, y + h), (0, 255, 0), 3) 

		if prediction[1]<500: 

		cv2.putText(im, '% s - %.0f' %
(names[prediction[0]], prediction[1]), (x-10, y-10), 
cv2.FONT_HERSHEY_PLAIN, 1, (0, 255, 0)) 
		else: 
		cv2.putText(im, 'not recognized', 
(x-10, y-10), cv2.FONT_HERSHEY_PLAIN, 1, (0, 255, 0)) 

	cv2.imshow('OpenCV', im) 
	
	key = cv2.waitKey(10) 
	if key == 27: 
		break

    </code>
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