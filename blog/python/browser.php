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
    <title>Own Browser - Python - Venugopal Bedar</title>
    <!-- Linking Favicon -->
    <link rel="shortcut icon" type="image/png" href="../../images/my image.png">

    <!-- Linking Stylesheet page -->
    <link rel="stylesheet" href="../..//blog/mainpage.css" type="text/css"/>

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
    <img src="../../images/my image.png" alt="" width="45" height="20" style="border: 2px solid white; border-radius: 50%;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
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
            <h1 class="display-3">Browser in Python!</h1><br>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTdSiYMPVnxWHxqu2LZQCZ4f8dQUWYse6X1DA&usqp=CAU" alt=".">
            <br><br>
            <h2 class="h2">About My Project</h2>
            This is one of my great projects because I have made a way from which you can talk to the world.
            In this project I made a browser using python and some pakages of python. In fact all the jobs are
            done by libraries of python but it took a lot of hard work for researching suitable libraries.
            In this project I made a simple browser from which you can visit web pages. Just enter the url, 
            hit return (enter) and there we go. <br>
            This browser has many more features such as -

            <ul>
                <li>You can reload the page just by clicking on the reload button</li>
                <li>By default you will be redirected to google.com site</li>
                <li>You can visit any of the site just by entering the site in url bar.</li>
                <li>You can come back or go forward just like in common browsers.</li>

            </ul>
            <br><br><hr><br>
            <h2 class="h2">Required Libraries</h2>
            You will need some libraries of python which will do more than half job of our project.
            And you can install them on you system just by using pip. For using pip you need your 
            system python installed in it. <br>
            Below I have mentioned required libraries.
            <ul>
                <li>PyQt5
<pre><code class="language-python">pip install PyQt5</code></pre>
                </li>
            </ul>
            <br><br><hr><br>
            <h2 class="h2">Complete Code</h2>
            Here is the complete code! Just hover it and click on copy and paste the code. And that's it.
<pre><code class="language-python">from PyQt5.QtWidgets import *
from PyQt5.QtWebEngineWidgets import *
from PyQt5.QtCore import *
import sys

class MainWindow(QMainWindow):
    def __init__(self):
        super(MainWindow, self).__init__()
        self.browser = QWebEngineView()
        self.browser.setUrl(QUrl('http://google.com'))
        self.setCentralWidget(self.browser)
        self.showMaximized()

        #Navbar
        navbar = QToolBar()
        self.addToolBar(navbar)

        back_btn = QAction('Back', self)
        back_btn.triggered.connect(self.browser.back)
        navbar.addAction(back_btn)

        forward_btn = QAction('Forward', self)
        forward_btn.triggered.connect(self.browser.forward)
        navbar.addAction(forward_btn)

        reload_btn = QAction('Reload', self)
        forward_btn.triggered.connect(self.browser.reload)
        navbar.addAction(reload_btn)

        home_btn = QAction('Home', self)
        home_btn.triggered.connect(self.navigate_home)
        navbar.addAction(home_btn)

        self.url_bar = QLineEdit()
        self.url_bar.returnPressed.connect(self.navigate_to_url)
        navbar.addWidget(self.url_bar)

    def navigate_home(self):
        self.browser.setUrl('http://google.com')

    def navigate_to_url(self):
        url = self.url_bar.text()
        self.browser.setUrl(QUrl(url))
app = QApplication(sys.argv)
QApplication.setApplicationName("Venugopal's Browser")
window = MainWindow()
app.exec_()</code></pre>
        </article>
    </main>

<?php
include "./common/footer.html";
include "./common/darkmode.html";
?>
</body>

</html>