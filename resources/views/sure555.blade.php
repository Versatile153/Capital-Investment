<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spin to Win Game</title>
    <style>
        /* General Page Styling */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: radial-gradient(circle, #333, #111);
            font-family: Arial, sans-serif;
            color: #fff;
        }

        /* Wheel Container */
        .wheel-container {
            position: relative;
            text-align: center;
        }

        /* Wheel */
        .wheel {
            width: 400px;
            height: 400px;
            border-radius: 50%;
            position: relative;
            transition: transform 4s cubic-bezier(0.33, 1, 0.68, 1);
            border: 5px solid #fff;
        }

        /* Slices */
        .slice {
            position: absolute;
            width: 50%;
            height: 50%;
            text-align: center;
            line-height: 130px;
            color: #fff;
            font-weight: bold;
            font-size: 18px;
            transform-origin: 100% 100%;
            clip-path: polygon(100% 0, 100% 100%, 0% 100%);
        }

        /* Specific Slice Colors with Gradient */
        .slice:nth-child(1) { transform: rotate(0deg); background: linear-gradient(135deg, #f39c12, #e67e22); }
        .slice:nth-child(2) { transform: rotate(60deg); background: linear-gradient(135deg, #333, #444); }
        .slice:nth-child(3) { transform: rotate(120deg); background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        .slice:nth-child(4) { transform: rotate(180deg); background: linear-gradient(135deg, #3498db, #2980b9); }
        .slice:nth-child(5) { transform: rotate(240deg); background: linear-gradient(135deg, #333, #444); }
        .slice:nth-child(6) { transform: rotate(300deg); background: linear-gradient(135deg, #e67e22, #d35400); }

        /* Pointer */
        .pointer {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-bottom: 30px solid #f1c40f;
            z-index: 10;
        }

        /* Spin Button */
        #spin-btn {
            margin-top: 30px;
            padding: 15px 25px;
            font-size: 20px;
            cursor: pointer;
            background-color: #e67e22;
            color: #fff;
            border: none;
            border-radius: 5px;
        }

        /* Result Overlay */
        #result-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            color: #f1c40f;
            font-size: 30px;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        /* Money Animation */
        .money-animate {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 30px;
            height: 30px;
            animation: fly 2s ease-in-out infinite;
        }

        /* Flying Money Keyframes */
        @keyframes fly {
            0% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            100% { transform: translate(calc(-50% + 100px), calc(-50% - 200px)) scale(0.5); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="wheel-container">
        <div class="pointer"></div>
        <div class="wheel" id="wheel">
            <div class="slice"> $10 </div>
            <div class="slice"> Try Again </div>
            <div class="slice"> $50 </div>
            <div class="slice"> $20 </div>
            <div class="slice"> No Win </div>
            <div class="slice"> $100 </div>
        </div>
        <button id="spin-btn">Spin!</button>

        <!-- Result Overlay -->
        <div id="result-overlay">
            <div id="result"></div>
            <img id="result-image" src="" alt="Result Image" style="width: 200px; margin-top: 20px;">
        </div>
    </div>

    <script>
        const wheel = document.getElementById('wheel');
        const spinBtn = document.getElementById('spin-btn');
        const resultOverlay = document.getElementById('result-overlay');
        const resultDiv = document.getElementById('result');
        const resultImage = document.getElementById('result-image');
        const prizeValues = ['$10', 'Try Again', '$50', '$20', 'No Win', '$100'];
        const winImageUrl = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTwwzOveWJt0k5tc5o3lPTeMH-XCr5zACtm-A&s'; // Replace with winning image URL
        const loseImageUrl = 'https://hbr.org/resources/images/article_assets/2024/06/Jun24_27_171266471-383x215.jpg'; // Replace with losing image URL
        let spinning = false;

        spinBtn.addEventListener('click', () => {
            if (spinning) return;
            spinning = true;
            resultOverlay.style.display = 'none'; // Hide previous result

            const randomDegree = Math.floor(Math.random() * 3000) + 2000;
            wheel.style.transform = `rotate(${randomDegree}deg)`;

            setTimeout(() => {
                const normalizedDegree = randomDegree % 360;
                const sliceAngle = 360 / prizeValues.length;
                const winningSlice = Math.floor(normalizedDegree / sliceAngle);
                const prize = prizeValues[prizeValues.length - 1 - winningSlice];

                if (prize === 'No Win' || prize === 'Try Again') {
                    resultDiv.innerHTML = "You didn't win, try again!";
                    resultImage.src = loseImageUrl;
                } else {
                    resultDiv.innerHTML = `Congratulations! You won: ${prize}`;
                    resultImage.src = winImageUrl;
                    showFlyingMoney(); // Display money animation on win
                }

                resultOverlay.style.display = 'flex'; // Show result overlay
                

                setTimeout(() => {
                    resultOverlay.style.display = 'none'; // Hide result after 2 seconds
                }, 4000);

                spinning = false;
            }, 4000);
        });



        // Function to display flying money animation
        function showFlyingMoney() {
            for (let i = 0; i < 15; i++) {
                const money = document.createElement('div');
                money.classList.add('money-animate');
                money.innerHTML = Math.random() > 0.5 ? '💵' : '💴';
                money.style.left = `${Math.random() * 100}%`;
                money.style.top = `${Math.random() * 100}%`;
                document.body.appendChild(money);

                // Remove after animation
                setTimeout(() => document.body.removeChild(money), 2000);
            }
        }
    </script>
</body>
</html>
