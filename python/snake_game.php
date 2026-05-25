<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snake Game - Python Projects - Venugopal Bedar</title>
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
            <h1>Snake Game in Python</h1>
            <h2>What is Snake Game?</h2>
            <p>Snake is a world popular game which we all had played in our keypad mobiles and made hiscores. It is a game in which we have to make our snake to eat apples. If we hit the wall or eat ourselves, we lose. <br>
            <p>And today we are going to make the same game using python programming language. We are going to use a python module named Pygame. Pygame provides us many features that are used in making games. </p>
            <br><br>
            <h2>Required python modules</h2>
            <p>You can downlaod python modules using the command <b>pip install (modulename)</b></p>
            <br>
            <p>Here are the modules which you need to download and import in your code.</p>
            <pre class="language-js">
    <code>pip install pygame</code>
</pre>
            <
            <br><br>
            <h2>Here is the complete code</h2>
            <pre><code class="language-python">import pygame
import random
import sys
import os

pygame.mixer.init()
pygame.init()
# colors
white = (255, 255, 255)
red = (255, 0, 0)
black = (0, 0, 0)
grey = (110, 110, 110)
light_blue = (110, 189, 241)
dark_blue = (0, 93, 155)
# diplay area
screen_width=900
screen_height=500
gameWindow = pygame.display.set_mode((screen_width, screen_height))

#Background Image
bgimg = pygame.image.load("snakebg.jpeg")
bgimg = pygame.transform.scale(bgimg, (screen_width, screen_height)).convert_alpha()
# game title
pygame.display.set_caption("Snake by VENUGOPAL")
pygame.display.update()

clock = pygame.time.Clock()
font = pygame.font.SysFont(None, 55)


def text_screen(text, color, x, y):
    screen_text = font.render(text, True, color)
    gameWindow.blit(screen_text, [x,y])

def plot_snake(gameWindow, color, snk_list, snake_size):
    # print(snk_list)
    for x,y in snk_list:
        pygame.draw.rect(gameWindow, color, [x, y, snake_size, snake_size])

def welcome():
    exit_game = False
    while not exit_game:
        gameWindow.fill(white)
        text_screen("Welcome To SNAKES by Venugopal", light_blue, 110, 190)
        text_screen("Press ENTER to start",grey , 230, 250)
        # text_screen("Hiscore: " + hiscore ,grey , 230, 250)
        for event in pygame.event.get():
            if event.type==pygame.QUIT:
                exit_game=True
            if event.type==pygame.KEYDOWN:
                if event.key==pygame.K_RETURN:
                    # pygame.mixer.music.load('F:\HP\Music\Jarico - Landscape [NCS BEST OF].mp3')
                    # pygame.mixer.music.play(-1)
                    gameloop()
        pygame.display.update()
        clock.tick(50)

# game loop
def gameloop():
    
        # Game specific varialbles
    exit_game = False
    game_over = False
    snake_x = 45
    snake_y = 55
    snake_size = 20
    fps= 20
    velocity_x = 0
    velocity_y = 0
    food_x = random.randint(40,screen_width-40)
    food_y = random.randint(40,screen_height-40)
    food_size = 20
    score = 0

    snk_list = []
    snk_length = 1
    # check if hiscore file exists
    
    with open("HighScoreOfSnakeGame.txt","r") as f:
        hiscore = f.read()
    
    while not exit_game:
        if game_over:
            gameWindow.fill(red)
            text_screen(f'''Game Over! Press enter to continue''', white, 100, 200)
            text_screen("Score: " + str(score) + "  Hiscore : " + str(hiscore),red, 5,5)
            with open("HighScoreOfSnakeGame.txt","w") as f:
                f.write(str(hiscore))
            hit = pygame.mixer.Sound('hit.wav')    
            hit.play()
            return True
            # hit = pygame.mixer.Sound('die.wav')    
            # hit.play()
            # return True
            
            gameOver = pygame.mixer.Sound('Game_Over.ogg')    
            gameOver.play()
            return True
            for event in pygame.event.get():
                if event.type == pygame.QUIT:
                    exit_game = True
                if event.type == pygame.KEYDOWN:
                    if event.key==pygame.K_RETURN:  
                        welcome()  
        else:    
            for event in pygame.event.get():
                if event.type == pygame.QUIT:
                    exit_game = True
                if event.type == pygame.KEYDOWN:
                    if event.key==pygame.K_RIGHT:
                        velocity_x = 7 
                        velocity_y = 0   
                    elif event.key==pygame.K_LEFT:
                        velocity_x = -7    
                        velocity_y = 0
                    elif event.key==pygame.K_UP:
                        velocity_y =  -7 
                        velocity_x = 0   
            
                    elif event.key==pygame.K_DOWN:
                        velocity_y = 7
                        velocity_x = 0 
                    # Below is cheat code    
                    elif (event.key==pygame.K_RCTRL or event.key==pygame.K_LCTRL) and event.key==pygame.K_p:
                        score+=5       
            
            snake_x = snake_x + velocity_x
            snake_y = snake_y + velocity_y

            if abs(snake_x - food_x)<20 and abs(snake_y - food_y)<20:
                score +=10
                # print("Score: ", score * 10)
                food_x = random.randint(20, screen_width-10)
                food_y = random.randint(20, screen_height-10)
                snk_length += 12
                point = pygame.mixer.Sound('point.wav')
                point.play()

                if score>int(hiscore):
                    hiscore = score

            gameWindow.fill(white)
            gameWindow.blit(bgimg, (0, 0))
            text_screen("Score: " + str(score) + "  Hiscore : " + str(hiscore),dark_blue, 5,5)
            pygame.draw.rect(gameWindow, red, [food_x, food_y, food_size, food_size])

            head= []
            head.append(snake_x)
            head.append(snake_y)
            snk_list.append(head)

            if len(snk_list)>snk_length:
                del snk_list[0]

            if head in snk_list[:-1]:
                game_over = True    


            if snake_x<0 or snake_x>screen_width or snake_y<0 or snake_y>screen_height:
                game_over=True
                # print("Game Over")
            # pygame.draw.rect(gameWindow, black, [snake_x, snake_y, snake_size, snake_size])
            plot_snake(gameWindow, black, snk_list, snake_size)
        pygame.display.update()
        clock.tick(fps)


    pygame.quit()
    quit()
welcome()    
# gameloop()    </code>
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
