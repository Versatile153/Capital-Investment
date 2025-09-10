@extends('layouts.app')

@section('content')

<head>
    <!-- Other meta tags -->
    <script src="https://cdn.jsdelivr.net/npm/phaser@3.55.2/dist/phaser.js"></script>
</head>

<div class="container">
    <h1 class="text-center" style="color: #000060; font-size: 14px;">Treasure Hunt</h1>
    <div id="race-container" style="width: 800px; height: 600px; margin: 0 auto; border: 1px solid red;"></div>
    <div class="text-center mt-3">
        <button id="start-button" class="btn btn-primary">Start Game</button>
    </div>
    <div id="treasure-count" class="text-center mt-3" style="font-size: 18px; color: #000060;"></div>
    <div id="notifications"></div> <!-- Notification container -->
</div>

<script src="{{ mix('js/race.js') }}"></script>
<script>
    const game = new Phaser.Game({
        type: Phaser.AUTO,
        width: 800,
        height: 600,
        parent: 'race-container',
        scene: {
            preload: preload,
            create: create,
            update: update
        }
    });

    let treasures = [];
    let treasureCount = 0;
    let road;
    let roadSpeed = 2; // Speed of the road scroll
    let gameInProgress = false;
    let timeLeft = 20; // Game duration in seconds
    let startTime;
    let timer;
    let notificationsFetched = false; // Track whether notifications have been fetched already

    // Preload function to load images
    function preload() {
        this.load.image('road', '/images/png-clipart-road-computer-icons-road-angle-highway-removebg-preview.png');
        this.load.image('treasure', '/images/images__1_-removebg-preview.png'); // Correct image path
    }

    // Create function to initialize the game objects and animations
    function create() {
        // Add background (road)
        road = this.add.tileSprite(400, 300, 800, 600, 'road');
        road.setScale(2); // Adjust scale to fit the screen

        // Button for starting the game
        const startButton = document.getElementById('start-button');
        startButton.addEventListener('click', startGame);

        // Treasure count display
        const treasureDisplay = document.getElementById('treasure-count');
        treasureDisplay.innerHTML = `Treasures Found: 0`;

        // Fetch notifications only once
        if (!notificationsFetched) {
            fetchNotifications();
            notificationsFetched = true; // Set flag to true after fetching
        }
    }

    // Start the game when the button is clicked
    function startGame() {
        if (gameInProgress) return; // Prevent starting a new game while one is running

        gameInProgress = true;
        treasures = [];
        treasureCount = 0;
        timeLeft = 20; // Reset the timer

        // Display the treasure count
        const treasureDisplay = document.getElementById('treasure-count');
        treasureDisplay.innerHTML = `Treasures Found: 0`;

        // Start the game logic
        startTime = Date.now();
        timer = setInterval(updateTimer, 1000); // Update the timer every second

        // Start spawning treasures along the road
        spawnTreasure.call(this);
    }

    // Spawn a new treasure at a random position along the road
    function spawnTreasure() {
        if (!gameInProgress) return;

        // Create a new treasure at a random horizontal position along the road
        let xPos = Phaser.Math.Between(100, 700); // Random x position
        let treasure = this.add.sprite(xPos, -50, 'treasure'); // Start above the screen
        treasures.push(treasure);

        // Animate treasure falling from top to bottom
        this.tweens.add({
            targets: treasure,
            y: 600, // Move to the bottom of the screen (visible area)
            duration: 4000, // Duration for treasure to fall (slower)
            ease: 'Linear',
            onComplete: () => {
                // Once the treasure has fallen off screen, remove it from the array
                treasures = treasures.filter(t => t !== treasure);
            }
        });

        // Keep spawning treasures more frequently (every 1.5 seconds instead of 2 seconds)
        setTimeout(() => spawnTreasure.call(this), 1500);
    }

    // Update the game timer every second
    function updateTimer() {
        let elapsedTime = Math.floor((Date.now() - startTime) / 1000);
        if (elapsedTime >= timeLeft) {
            clearInterval(timer);
            stopGame();
        }
    }

    // Stop the game and display the result
    function stopGame() {
        gameInProgress = false;

        // Display the final count of treasures encountered
        const treasureDisplay = document.getElementById('treasure-count');
        treasureDisplay.innerHTML = `Game Over! Treasures Found: ${treasureCount}`;
    }

    // Update function for game logic each frame
    function update() {
        if (!gameInProgress) return;

        // Move the road (scroll effect)
        road.tilePositionY -= roadSpeed;

        // Check if treasures have reached the bottom (were "collected" or encountered)
        treasures.forEach(treasure => {
            if (treasure.y >= 600 && treasure.y <= 650) {
                // Count treasures that are "encountered" along the way
                treasureCount++;
                treasure.destroy();
            }
        });

        // Update the treasure count display every second
        const treasureDisplay = document.getElementById('treasure-count');
        treasureDisplay.innerHTML = `Treasures Found: ${treasureCount}`;
    }

    // Show notification when an error or message is triggered
    function showNotification(message) {
        const notificationContainer = document.getElementById('notifications');
        
        if (notificationContainer) {
            const notification = document.createElement('div');
            notification.innerText = message;
            notificationContainer.appendChild(notification);
        } else {
            console.error("Notification container not found");
        }
    }

    // Function to simulate fetching notifications (for example, you could fetch them from an API)
    function fetchNotifications() {
        // Simulate fetching notifications
        setTimeout(() => {
            const notifications = [
                "New Treasure Found!",
                "Game Over! You scored: " + treasureCount
            ];
            notifications.forEach(message => showNotification(message));
        }, 5000);  // Simulating a fetch after 5 seconds
    }
</script>

@endsection
