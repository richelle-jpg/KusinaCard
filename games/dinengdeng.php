<?php
// games/dinengdeng.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dinengdeng Cooking Game</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #1a1a1a;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .game-container {
            max-width: 600px;
            margin: 0 auto;
            background: #2a2a2a;
            padding: 20px;
            border-radius: 10px;
        }
        .cooking-pot {
            width: 200px;
            height: 150px;
            background: #333;
            border-radius: 0 0 100px 100px;
            margin: 20px auto;
            position: relative;
            overflow: hidden;
        }
        .ingredient {
            position: absolute;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.5s;
        }
        .bubble {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            animation: float 2s infinite;
        }
        @keyframes float {
            0% { transform: translateY(0); opacity: 1; }
            100% { transform: translateY(-100px); opacity: 0; }
        }
        .timer {
            font-size: 48px;
            margin: 20px 0;
        }
        .controls {
            margin: 20px 0;
        }
        .btn {
            background: #e50914;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin: 10px;
        }
        .btn:disabled {
            background: #666;
            cursor: not-allowed;
        }
        .ingredient-list {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        .ingredient-item {
            padding: 10px;
            background: #444;
            border-radius: 5px;
            min-width: 80px;
        }
        .ingredient-item.added {
            background: #4CAF50;
        }
        .score {
            font-size: 20px;
            margin: 20px 0;
        }
        .feedback {
            margin: 20px 0;
            font-size: 18px;
            min-height: 27px;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Dinengdeng Cooking Game</h1>
        <p>Cook the perfect Dinengdeng by adding ingredients at the right time!</p>
        
        <div class="score">Score: <span id="score">0</span></div>
        <div class="feedback" id="feedback"></div>
        
        <div class="timer" id="timer">02:00</div>
        
        <div class="cooking-pot" id="cookingPot">
            <!-- Ingredients and bubbles will be added here -->
        </div>
        
        <div class="ingredient-list" id="ingredientList"></div>
        
        <div class="controls">
            <button class="btn" id="startBtn" onclick="startCooking()">Start Cooking</button>
            <button class="btn" id="resetBtn" onclick="resetGame()">Reset</button>
            <button class="btn" onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        const ingredients = [
            { name: 'Fish', emoji: '🐟', time: 30, points: 20 },
            { name: 'Eggplant', emoji: '🍆', time: 60, points: 15 },
            { name: 'Okra', emoji: '🫛', time: 90, points: 15 },
            { name: 'String Beans', emoji: '🫘', time: 120, points: 15 },
            { name: 'Bitter Melon', emoji: '🥒', time: 150, points: 20 },
            { name: 'Tomato', emoji: '🍅', time: 180, points: 10 }
        ];
        
        let totalTime = 120; // 2 minutes in seconds
        let timeLeft = totalTime;
        let timerInterval;
        let score = 0;
        let cooking = false;
        let addedIngredients = [];
        
        function initGame() {
            // Create ingredient list
            const list = document.getElementById('ingredientList');
            list.innerHTML = '';
            
            ingredients.forEach(ingredient => {
                const item = document.createElement('div');
                item.className = 'ingredient-item';
                item.innerHTML = `
                    <div>${ingredient.emoji}</div>
                    <div>${ingredient.name}</div>
                    <div>${formatTime(ingredient.time)}</div>
                `;
                item.dataset.name = ingredient.name;
                item.addEventListener('click', () => addIngredient(ingredient));
                list.appendChild(item);
            });
            
            updateTimerDisplay();
        }
        
        function startCooking() {
            if (cooking) return;
            
            cooking = true;
            document.getElementById('startBtn').disabled = true;
            timeLeft = totalTime;
            
            // Start timer
            timerInterval = setInterval(() => {
                timeLeft--;
                updateTimerDisplay();
                
                // Create bubbles randomly
                if (Math.random() < 0.3) {
                    createBubble();
                }
                
                if (timeLeft <= 0) {
                    endCooking();
                }
            }, 1000);
        }
        
        function updateTimerDisplay() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.getElementById('timer').textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            // Change color when time is running out
            if (timeLeft <= 30) {
                document.getElementById('timer').style.color = '#e50914';
            } else {
                document.getElementById('timer').style.color = 'white';
            }
        }
        
        function formatTime(seconds) {
            const mins = Math.floor(seconds / 60);
            const secs = seconds % 60;
            return `${mins}:${secs.toString().padStart(2, '0')}`;
        }
        
        function createBubble() {
            const pot = document.getElementById('cookingPot');
            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            
            const left = Math.random() * 180 + 10; // 10-190px
            bubble.style.left = `${left}px`;
            bubble.style.bottom = '0px';
            
            // Randomize animation
            const duration = 1 + Math.random() * 2; // 1-3 seconds
            bubble.style.animationDuration = `${duration}s`;
            
            pot.appendChild(bubble);
            
            // Remove bubble after animation
            setTimeout(() => {
                if (bubble.parentNode) {
                    bubble.parentNode.removeChild(bubble);
                }
            }, duration * 1000);
        }
        
        function addIngredient(ingredient) {
            if (!cooking || addedIngredients.includes(ingredient.name)) {
                return;
            }
            
            const currentTime = totalTime - timeLeft;
            const timeDiff = Math.abs(currentTime - ingredient.time);
            
            // Calculate points based on timing accuracy
            let points = 0;
            if (timeDiff <= 5) {
                points = ingredient.points;
                document.getElementById('feedback').textContent = `Perfect timing! +${points} points`;
                document.getElementById('feedback').style.color = '#4CAF50';
            } else if (timeDiff <= 15) {
                points = Math.floor(ingredient.points * 0.7);
                document.getElementById('feedback').textContent = `Good! +${points} points`;
                document.getElementById('feedback').style.color = '#FFC107';
            } else {
                points = Math.floor(ingredient.points * 0.3);
                document.getElementById('feedback').textContent = `Late! +${points} points`;
                document.getElementById('feedback').style.color = '#f44336';
            }
            
            score += points;
            document.getElementById('score').textContent = score;
            
            // Mark ingredient as added
            addedIngredients.push(ingredient.name);
            const item = document.querySelector(`.ingredient-item[data-name="${ingredient.name}"]`);
            item.classList.add('added');
            
            // Add ingredient to pot
            const pot = document.getElementById('cookingPot');
            const ingredientElement = document.createElement('div');
            ingredientElement.className = 'ingredient';
            ingredientElement.innerHTML = ingredient.emoji;
            ingredientElement.style.background = getRandomColor();
            
            // Random position in pot
            const left = Math.random() * 140 + 30; // 30-170px
            const bottom = Math.random() * 50 + 10; // 10-60px
            ingredientElement.style.left = `${left}px`;
            ingredientElement.style.bottom = `${bottom}px`;
            
            pot.appendChild(ingredientElement);
            
            // Clear feedback after 2 seconds
            setTimeout(() => {
                document.getElementById('feedback').textContent = '';
            }, 2000);
        }
        
        function getRandomColor() {
            const colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD'];
            return colors[Math.floor(Math.random() * colors.length)];
        }
        
        function endCooking() {
            clearInterval(timerInterval);
            cooking = false;
            
            // Calculate final score
            const missingIngredients = ingredients.filter(i => !addedIngredients.includes(i.name));
            let finalMessage = '';
            
            if (missingIngredients.length === 0) {
                finalMessage = 'Perfect Dinengdeng! You added all ingredients at the right time!';
                score += 50; // Perfect bonus
            } else if (missingIngredients.length <= 2) {
                finalMessage = 'Good job! Your Dinengdeng is almost perfect.';
                score += 20; // Good bonus
            } else {
                finalMessage = 'Your Dinengdeng needs more ingredients next time!';
            }
            
            document.getElementById('score').textContent = score;
            document.getElementById('feedback').textContent = finalMessage;
            document.getElementById('feedback').style.color = '#4CAF50';
            
            document.getElementById('startBtn').disabled = false;
        }
        
        function resetGame() {
            clearInterval(timerInterval);
            cooking = false;
            timeLeft = totalTime;
            score = 0;
            addedIngredients = [];
            
            document.getElementById('score').textContent = score;
            document.getElementById('feedback').textContent = '';
            document.getElementById('startBtn').disabled = false;
            document.getElementById('timer').style.color = 'white';
            
            // Clear pot
            document.getElementById('cookingPot').innerHTML = '';
            
            // Reset ingredient list
            const items = document.querySelectorAll('.ingredient-item');
            items.forEach(item => {
                item.classList.remove('added');
            });
            
            updateTimerDisplay();
        }
        
        // Initialize game
        initGame();
    </script>
</body>
</html>