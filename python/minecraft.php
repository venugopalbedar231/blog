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
            <h1>Minecraft in Python</h1>
            <h2>What is Minecraft?</h2>
            <p> Minecraft is a world popular game which needs no information. It is a game all about blocks. <br>
            <p>And today we are going to make the same game using python programming language. We are going to use an game engine as well as a python module named Ursina. Ursina provides us many features that are used in making fps games. Examples:- First Person control is provided by ursina which saves our lot of code and time in making fps games.</p>
            <br><br>
            <h2>Required python modules</h2>
            <p>You can downlaod python modules using the command <b>pip install (modulename)</b></p>
            <br>
            <p>Here are the modules which you need to download and import in your code.</p>
            <pre class="language-js">
    <code>pip install ursina</code>
</pre>
            <
            <br><br>
            <h2>Here is the complete code</h2>
            <pre><code class="language-python">from ursina import *
from ursina.prefabs.first_person_controller import FirstPersonController

app = Ursina()
grass_texture = load_texture('assets/grass_block.png')
stone_texture = load_texture('assets/stone_block.png')
brick_texture = load_texture('assets/brick_block.png')
dirt_texture  = load_texture('assets/dirt_block.png')
sky_texture   = load_texture('assets/skybox.png')
arm_texture   = load_texture('assets/arm_texture.png')
punch_sound   = Audio('assets/punch_sound',loop = False, autoplay = False)
block_pick = 1

window.fps_counter.enabled = False
window.exit_button.visible = False

def update():
	global block_pick

	if held_keys['left mouse'] or held_keys['right mouse']:
		hand.active()
	else:
		hand.passive()

	if held_keys['1']: block_pick = 1
	if held_keys['2']: block_pick = 2
	if held_keys['3']: block_pick = 3
	if held_keys['4']: block_pick = 4

class Voxel(Button):
	def __init__(self, position = (0,0,0), texture = grass_texture):
		super().__init__(
			parent = scene,
			position = position,
			model = 'assets/block',
			origin_y = 0.5,
			texture = texture,
			color = color.color(0,0,random.uniform(0.9,1)),
			scale = 0.5)

	def input(self,key):
		if self.hovered:
			if key == 'left mouse down':
				punch_sound.play()
				if block_pick == 1: voxel = Voxel(position = self.position + mouse.normal, texture = grass_texture)
				if block_pick == 2: voxel = Voxel(position = self.position + mouse.normal, texture = stone_texture)
				if block_pick == 3: voxel = Voxel(position = self.position + mouse.normal, texture = brick_texture)
				if block_pick == 4: voxel = Voxel(position = self.position + mouse.normal, texture = dirt_texture)

			if key == 'right mouse down':
				punch_sound.play()
				destroy(self)

class Sky(Entity):
	def __init__(self):
		super().__init__(
			parent = scene,
			model = 'sphere',
			texture = sky_texture,
			scale = 150,
			double_sided = True)

class Hand(Entity):
	def __init__(self):
		super().__init__(
			parent = camera.ui,
			model = 'assets/arm',
			texture = arm_texture,
			scale = 0.2,
			rotation = Vec3(150,-10,0),
			position = Vec2(0.4,-0.6))

	def active(self):
		self.position = Vec2(0.3,-0.5)

	def passive(self):
		self.position = Vec2(0.4,-0.6)

for z in range(20):
	for x in range(20):
		voxel = Voxel(position = (x,0,z))

player = FirstPersonController()
sky = Sky()
hand = Hand()

app.run()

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