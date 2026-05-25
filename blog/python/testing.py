import datetime
import pyttsx3
import speech_recognition as sr
import pyaudio
import wikipedia


engine = pyttsx3.init('sapi5')
voices = engine.getProperty('voices')
engine.setProperty('voice', voices[1].id)
def speak(audio):
    engine.say(audio)
    engine.runAndWait()


def wishMe():
    hour = int(datetime.datetime.now().hour)
    if hour>=0 and hour<12:
        speak("Good morning Sir")

    elif hour>=12 and hour < 18:
        speak("Good afternoon Sir")

    else:
        speak("Good evening Sir")
    speak("I am Jarvis A I Assistant . How can I help you?")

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


if __name__ == "__main__":
    # wishMe()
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
