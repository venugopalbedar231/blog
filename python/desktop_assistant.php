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
            <h1>Desktop Assistant</h1>
            <h2>What is Desktop Assistant?</h2>
            <p> You might have seen a computer which is controlled by our voice. It does many things. <br>
                <b>Example:-</b> Jarvis in Iron Man movie.</p>
            <p>And now we are going to create a desktop assistant like jarvis. Which make our works easier and can be controlled by voice.</p>
            <p>We are gonna make it using python and some python modules for recognising our voice and talking(Giving output using speaker).</p>
            <br><br>
            <h2>Features of this Desktop Assistant</h2>
            <ol>
                <li>Wishes you according to time</li>
                <li>Listen to your voice and returns it as a string</li>
                <li>Can send emails</li>
                <li>Can tell the meaning of words</li>
                <li>Can search anything on youtube</li>
                <li>Can search and tell the result of anything in wikipedia</li>
                <li>Can open different url on web browser</li>
                <li>Can open and close any apps</li>
                <li>Can play music</li>
                <li>Can tell time</li>
            </ol>
            <h2>Required python modules</h2>
            <p>You can downlaod python modules using the command <b>pip install (modulename)</b></p>
            <br>
            <p>Here are the modules which you need to download and import in your code.</p>
            <pre class="language-js">
    <code>pip install wikipedia</code>
</pre>
            <pre class="language-js">
    <code>pip install pyttsx3</code>
</pre>
            <pre class="language-js">
    <code>pip install requests</code>
</pre>
            <pre class="language-js">
    <code>pip install pyaudio</code>
</pre>
            <pre class="language-js">
    <code>pip install urllib</code>
</pre>
            <pre class="language-js">
    <code>pip install webbrowser</code>
</pre>
            <pre class="language-js">
    <code>pip install smtplib</code>
</pre>
            <pre class="language-js">
    <code>pip install nltk.corpus</code>
</pre>
            <pre class="language-js">
    <code>pip install pygame</code>
</pre>
            <pre class="language-js">
    <code>pip install PyDictionary</code>
</pre>
            <br><br>
            <h2>Here is the complete code</h2>
            <pre><code class="language-python">import pyttsx3
import requests
import datetime
import speech_recognition as sr
import pyaudio
import wikipedia
import urllib
import webbrowser
import random
import os
import smtplib
import ety
from nltk.corpus import wordnet
import sys
from os import environ
environ['PYGAME_HIDE_SUPPORT_PROMPT'] = '1'
from pygame import mixer
from PyDictionary import PyDictionary
# from googlesearch import search




# voiceType = 0
engine = pyttsx3.init('sapi5')
voices = engine.getProperty('voices')
engine.setProperty('voice' , voices[len(voices) - 1].id)
random = random.randint(0,10)
rate = engine.getProperty('rate')
engine.setProperty('rate', rate-10)     # Slows down the speaking speed of the engine voice.




# Fuctions
def speak(audio):
    engine.say(audio)
    engine.runAndWait()
def wishMe():
    hour = int(datetime.datetime.now().hour)
    if hour>=0 and hour<12:
        speak("Good morning Venugopal")

    elif hour>=12 and hour < 18:
        speak("Good afternoon Venugopal")    

    else:
        speak("Good evening Venugopal")    
    speak("I am Venugopal's A.I Assistant . How can I help you?")    
def takeCommand():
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
    return query


def sendEmail(to, content):
    
    server = smtplib.SMTP('smtp.gmail.com', 587)
    server.ehlo()
    server.starttls()
    server.login(yourEmail, yourPassword)
    server.sendmail(recieverEmail, to, content)
    server.close()

def getCompleteInfo(word):
    dictionary = PyDictionary()
    mean = {}
    mean = dictionary.meaning(word)
    synonyms = []
    antonyms = []  

def playOnYoutube(query_string):
    query_string = urllib.parse.urlencode({"search_query" : query})
    search_string = str("http://www.youtube.com/results?" + query_string)
    speak("Here's what you asked for. Enjoy!")
    webbrowser.open_new_tab(search_string)    

def sleep():
    r = sr.Recognizer()
    with sr.Microphone() as source:
        print("Sleeeping...")
        r.pause_threshold = 1
        audio = r.listen(source)

    try:
        # print("Recognizing...")    
        query = r.recognize_google(audio, language='en-in')
        print(f"User said: {query}\n")

    except Exception as e:
        # print(e)    
        # print("I couldn't catch that. Please Say that again..") 
        # speak("I couldn't catch that. Please Say that again..") 
        return "None"
    return query   

def find(name, path):
    for root, files in os.walk(path):
        if name in files:
            return os.path.join(root, name)           

 
# Main Function
if __name__ == "__main__":
    wishMe()
    while True:
        query = takeCommand()
        query = query.lower()
        # key = keyboarfdskgjdInput().lower



        # Logic for executing tasks based on query
        if 'wikipedia' in query:  #if wikipedia found in the query then this block will be executed
            speak('Searching Wikipedia...')
            print('Searching Wikipedia...')
            query = query.replace("wikipedia", "")
            results = wikipedia.summary(query, sentences=1) 
            speak("According to Wikipedia")
            print("According to Wikipedia")
            print(results)
            speak(results)
        elif "open youtube" in query:
            webbrowser.open("youtube.com")
        # elif "opVenugopalchrome" in query:
        elif "close chrome" in query:
            os.system('TASKKILL /F /IM sublime_text.exe')
            print("Closed Chrome Browser Successfully")
            speak("Closed Chrome Browser Successfully")  
        elif "open google" in query:
            if 'open google chrome' in query:
                codePath = "C:\\Program Files (x86)\\Google\\Chrome\\Application\\Chrome.exe"
                os.startfile(codePath)    
            if "close google chrome" in query:
                os.system('TASKKILL /F /IM Chrome.exe')
                print("Closed google chrome Successfully")
                speak("Closed google chrome Successfully")

            else:
                webbrowser.open("google.com") 
        elif "open stackoverflow" in query:
            webbrowser.open("stackoverflow.com")
        elif "open gmail" in query:
            webbrowser.open("gmail.com")
        elif 'play music' in query:
            music_dir = 'F:\\HP\\Music'
            songs = os.listdir(music_dir)
            # print(songs)    
            os.startfile(os.path.join(music_dir, songs[0]))
        elif "time" in query:
            strTime = datetime.datetime.now().strftime("%H:%M:%S")    
            print(f"The time is {strTime}")
            speak(f"The time is {strTime}")
        
        elif 'open sublime' in query:
            codePath = "C:\\Program Files (x86)\\Sublime Text 3\\sublime_text"
            os.startfile(codePath)
            print("Opening Sublime Text...")
            speak("opening sublime text")
        elif 'close sublime' in query:
            codePath = "C:\\Program Files (x86)\\Sublime Text 3\\sublime_text"
            os.system('TASKKILL /F /IM sublime_text.exe')
            print("Closed Sublime text Successfully")
            speak("Closed Sublime text Successfully")
        elif "website" in query:
            print("Okay, Enter a website of your choice")
            speak("Okay, Enter a website of your choice")
            customWeb = input("Type the URL: ")
            # speak("Type the URL")
            webbrowser.open(customWeb)
        elif "who are you" in query:
            print("I am Venugopal's Assistant. You can call me Assistant. I am made by Venugopal. He made me using Python code")    
            speak("I am Venugopal's Assistant. You can call me Assistant. I am made by Venugopal. He made me using Python code")    
        elif "play a game" in query:
            codePath = "F:\\HP\\Documents\\Code playground\\Snake Game #MadeByVenugopal\\snake_game_by_venugopal.exe"
            os.startfile(codePath)
            print("Opening Snake Game Made by Venugopal")
            speak("opening Snake Game Made by Venugopal")
        elif "open turbo" in query:
            codepath = "C:\\TURBOC3\\Turbo C++\\Turbo C++.exe"    
            os.startfile(codepath)
            print("Opening Turbo C++")
            speak("Opening Turbo C++")
        elif "close turbo" in query:
            codepath = "C:\\TURBOC3\\Turbo C++\\Turbo C++.exe"    
            os.system('TASKKILL /F /IM Turbo C++.exe')
            print("Closed Turbo C++ Successfully")
            speak("Closed Turbo C++ Successfully")
        elif "open notepad" in query:
            codepath = "C:\\Users\\HP\\AppData\\Roaming\\Microsoft\\Windows\\Start Menu\\Programs\\Accessories\\notepad"    
            os.startfile(codepath)
            print("Opening notepad")
            speak("Opening notepad")
        elif "close notepad" in query:
            codepath = "C:\\Users\\HP\\AppData\\Roaming\\Microsoft\\Windows\\Start Menu\\Programs\\Accessories\\notepad"    
            os.system('TASKKILL /F /IM notepad.exe')
            print("Closed notepad Successfully")
            speak("Closed notepad Successfully")
        elif 'open dictionary' in query or 'dictionary' in query:
            speak('What word should I look up for ?')
            word = takeCommand()
            getCompleteInfo(word) 
        elif 'find file' in query:
            speak('What is the name of the file that I should find ?')
            query = input("Name of the file: ")
            filename = query
            print(filename)
            speak('What would be the extension of the file ?')
            query = input("Extension of the file: ")
            query = query.lower()
            extension = query
            print(extension)
            fullname = str(filename) + '.' + str(extension)
            print(fullname)
            path = r'F:\\'
            location = find(fullname,path)
            speak('File is found at the below location')
            print(location)
        if 'play on youtube' in query:
            speak('What should I look up for ?')
            query = input("Search on YouTube: ")
            playOnYoutube(query)             
          

        elif "email" in query:
            try:
                print("For security reason, we are asking you to type your email and password to keep you logged in. And your information will never leak\n\n\n\n")
                speak("okay. For security reason, we are asking you to type your email and password to keep you logged in. And your information will never leak")
                speak("Please enter your emial")
                yourEmail = input("Please enter your emial : ")
                speak("Please enter your password")
                yourPassword = input("Please enter your password : ")
                speak("Enter the Email ID to which you are sending mail")
                recieverEmail = input("Enter the Email ID to which you are sending mail : ")
                speak("Please say YES, if you want to  ")   
                content = takeCommand() 
                content = input("Or type the content: ")
                to = recieverEmail    
                sendEmail(to, content)
                speak("Congradulations, Email has been sent successfully!")
            except Exception as e :    
                print(e)
                speak("Sorry sir, I am failed in sending email. Please try again")
                print("Sorry sir, I am failed in sending email. Please try again")
        elif 'quit' in query or 'bye' in query:
            print('Alright. Have a nice day. See you next time. Bye......')
            speak('Alright. Have a nice day. See you next time. Bye......')
            sys.exit() 
        # elif "sleep" in query:
        #     sleep() 
        #     if "start" in query:
        #         exit    


        # else:
        #     print("Sorry I didnt catch that. Please try again")      
        #     speak("Sorry I didnt catch that. Please try again")      
        
    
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