<?php

//This will redirect user to login page if they are not logged in
session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
    $isLoggedIn = false;
}
else{
    $isLoggedIn = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Screen Recorder in Python - Venugopal Bedar</title>
    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="../../images/my image.png">

    <!-- Linking Stylesheet page -->
    <link rel="stylesheet" href="../..//blog/mainpage.css" type="text/css" />

    <!-- Linking Bootstrap -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <!-- Linking Bulma CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.2/css/bulma.min.css">

    <!-- Linking Prism CSS -->
    <link href="../../common/prism.css" rel="stylesheet" />

    <!-- Linking Prism JS -->
    <script src="../../common/prism.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <!-- Linking Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-JEW9xMcG8R+pH31jmWH6WWP0WintQrMb4s7ZOdauHnUtxwoG2vI5DkLtS3qm9Ekf" crossorigin="anonymous">
        </script>

    <!-- Linking Bootstrap JQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>

</head>

<body>
    <header>
        <!--Navigation Bar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="../../">
                    <img src="../../images/my image.png" alt="" width="45" height="20"
                        style="border: 2px solid white; border-radius: 50%;">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="../../">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="#">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" href="">Blog</a>
                        </li>
                    </ul>
                    <form class="d-flex">
                        <?php
        if($isLoggedIn){
            echo '<a href="../../logout/logout.php" class="btn btn-outline-danger me-md-2">Log Out</a>';
        }
        else{
            echo '<a href="../../signin" class="btn btn-outline-success me-md-2">Sign In</a>
            <a href="../../login" class="btn btn-outline-primary">Log In</a>';
        }
      ?>

                    </form>
                </div>
            </div>
        </nav>
    </header>

    <div style="height: 120px;"></div>


    </div>
    <main>
        <article class="lead">
            <h1 class="display-3">Screen Recorder</h1><br>
            <img src="data:image/jpeg;base64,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" alt="Screen Recorder">
            <h2 class="h2">About my Project</h2>
            You might have used different softwares to record your screen just like OBS Studio.
            Screen recorder capures everything as you start it and it also has an option to
            record your face using cameras and display your face with the recorded screen. <br>
            Here I have tried to make the same thing using python programming language.
            Its a simple screen recording software where you can - <br>
            <ul>
                <li>Record your screen</li>
                <li>Record your face using front camera of your system</li>
                <li>Save the recorded video</li>
                <li>Save the recorded clip using the file name as current time</li>
            </ul> <br>
            <hr>
            <br>
            <h2 class="h2">Using Libraries</h2>
            Here I am using some python libraries which make our life easy, save a lot of work and
            save our time.
            <br>
            So let's install some of those libraries which we are going to use in our code. 
            Go ahead and type the commands given below in your terminal in order to install the libraries.
            <br>
            <ol>
                <li>
                    Pillow
<pre><code class="language-python">pip install pillow</code></pre>
                </li>
                <li>
                    Numpy
<pre><code class="language-python">pip install numpy</code></pre>
                </li>
                <li>
                    cv2
<pre><code class="language-python">pip install cv2</code></pre>
                </li>
                <li>
                    win32
<pre><code class="language-python">pip install win32</code></pre>
                </li>
            </ol>
            <br><br><hr><br>
            <h2 class="h2">Complete Code.</h2>
            Here is the complete code of our app
<pre><code class="language-python">from PIL import ImageGrab
import numpy as np
import cv2
from win32.win32api import GetSystemMetrics
import datetime

width = GetSystemMetrics(0)
height = GetSystemMetrics(1)
time_stamp = datetime.datetime.now().strftime('%Y-%m-%d %H-%M')
file_name = f'{time_stamp}.mp4'
fourcc = cv2.VideoWriter_fourcc('m', 'p', '4', 'v')
captured_video = cv2.VideoWriter(file_name, fourcc, 20.0, (width, height))

webcam = cv2.VideoCapture(0)

while True:
    img = ImageGrab.grab(bbox=(0, 0, width, height))
    img_np = np.array(img)
    img_final = cv2.cvtColor(img_np, cv2.COLOR_BGR2RGB)
    _, frame = webcam.read()
    fr_height, fr_width, _ = frame.shape
    img_final[0:fr_height, 0:fr_width, :] = frame[0: fr_height, 0: fr_width, :]
    cv2.imshow("Venugopal's Screen Recorder", img_final)
    # cv2.imshow('webcam', frame)
    captured_video.write(img_final)
    if cv2.waitKey(10) == ord('q'):
        break</code></pre>
        </article>
    </main>

    <?php
include "./common/footer.html";
include "./common/darkmode.html";
?>
</body>

</html>