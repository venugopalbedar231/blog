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
    <title>Desktop Assistant - Python - Venugopal Bedar</title>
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


    <!-- OffCanvas -->
    <div>
        <button style="position: fixed;top: 71px;" class="btn btn-secondary" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions" style="z-index: 200;">Other Projects</button>
    </div>

    <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions"
        aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
            <h3 class="offcanvas-title h3" id="offcanvasWithBothOptionsLabel">Other Python Projects</h3>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
           <ul class="list-group">
               <li class="list-group-item"><a href="#">LISTOFPROJECTS</a></li>
           </ul>
        </div>
    </div>
    <main>
        <article class="lead">
            <h1 class="display-3">Desktop Assistant</h1><br>
            <img src="data:image/jpeg;base64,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" alt=".">
            <br><br>
            <h2 class="h2">About My Project</h2>
            This projects is a python program which does a lot of things and by taking the input of our voice. It can also speak! 
            It resembles the <b>Jarvis</b> in iron man movie. <br> 
            Behind the scene, the process that was done by the program is just converting our voice into a string using <b> speechrecognition </b>module 
            in python with google voice to text converter. <br>
            Then we use <b>pyttsx3</b> module in python to convert a string into a voice and echo it in male or female voice. <br>
            Now we use if and else statements to do certain tasks as user will say something. <br><br><hr><br>
            OK, now let us start by importing modules for recognising voice using microphone and echoing voice using speaker then we need another
            module for playing sound. <br><br>
            <pre><code class="language-python">import pyttsx3
import speech_recognition as sr
import pyaudio</code></pre>
            <small>Note: If you are using python version 3.8 or later then you might face an error with pyaudio, then you need to download .whl
                file from <a href="https://www.lfd.uci.edu/~gohlke/pythonlibs/#pyaudio">HERE</a>
            </small>
            <br><br><hr><br>
            Now let's create a function called speak which takes a string as an argument and pronounce it.
            <br><br>
            <pre><code class="language-python">engine = pyttsx3.init('sapi5')
voices = engine.getProperty('voices')
engine.setProperty('voice', voices[1].id)
def speak(audio):
    engine.say(audio)
    engine.runAndWait()</code></pre><br><br><hr><br>

Now let's write a function that wishes you according to time and for getting time we need to import datetime
<pre><code class="language-python">import datetime
def wishMe():
    hour = int(datetime.datetime.now().hour)
    if hour>=0 and hour<12:
        speak("Good morning Sir")

    elif hour>=12 and hour < 18:
        speak("Good afternoon Sir")    

    else:
        speak("Good evening Venugopal")    
    speak("I am Jarvis sir. How can I help you?")  
</code></pre><br><br><hr><br>
Now let's write a function that will take commands from the user from microphone.
<pre><code class="language-python">def takeCommand():
    #It takes microphone input from the user and returns string output

    r = sr.Recognizer()
    with sr.Microphone() as source:
        print("Listening...")
        r.pause_threshold = 1
        audio = r.listen(source)

    try:
        print("Recognizing...")    
        query = r.recognize_google(audio, language='en-in')
        print(f"User said: {query}\n")

    except Exception as e:
        print(e)    
        print("I couldn't catch that. Please Say that again..") 
        speak("I couldn't catch that. Please Say that again..") 
        return "None"
    return query</code></pre>
<br><br><hr><br>
So now we can create a new function for testing whether the program is running or not. Let's write a wish me program which wishes you 
according to time.
And for using the current time we need to import the datetime library in python.
Better to add that import statement at the beginning of the file.
<pre><code class="language-python">import datetime
def wishMe():
    hour = int(datetime.datetime.now().hour)
    if hour>=0 and hour<12:
        speak("Good morning Sir")

    elif hour>=12 and hour < 18:
        speak("Good afternoon Sir")

    else:
        speak("Good evening Sir")
    speak("I am Jarvis A I Assistant . How can I help you?")
</code></pre>
<br><br><hr><br>
Alright now it's time to run our program. For executing the function let's write a 
main function.
<pre><code class="language-python">if __name__ == "__main__":
    wishMe()</code></pre>
<br><br><hr><br>
Now we will make our program to do some jobs as user gives command. One of the most amazing
task is that giving the user information from wikipedia when wikipedia is included with the 
query in the command. And for using wikipedia we need to import wikipedia.
 That is pretty simple. We make a query variable which converts the value from 
takeCommand function and converts it to lower case. And then we use some if and else conditions to
check whether a particular word is in user's command or not. We will enclose them in a infinite loop.
<pre><code class="language-python">import wikipedia
while True:
    query = takeCommand().lower()

    # Logic for executing tasks based on query
    if  'wikipedia' in query:
            try:
                speak('Searching Wikipedia...')
                query = query.replace("wikipedia", "")
                results = wikipedia.summary(query, sentences=2)
                speak("According to Wikipedia")
                print(results)
                speak(results)
            except Exception as e:
                query = query.replace("wikipedia", "")
                print(f"The wikipedia query that you have asked which is {query} does not match")
                speak("The wikipedia query that you have asked does not match")
</code></pre>

        </article>
    </main>

<?php
include "./common/footer.html";
include "./common/darkmode.html";
?>
</body>

</html>