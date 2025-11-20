<?php
// games/patupat.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patupat Pattern Game</title>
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
        .pattern-display, .player-pattern {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
            min-height: 80px;
        }
        .pattern-piece {
            width: 60px;
            height: 60px;
            background: #333;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .pattern-piece.active {
            background: #e50914;
        }
        .pattern-piece.correct {
            background: #4CAF50;
        }
        .pattern-piece.incorrect {
            background: #f44336;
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
        .score {
            font-size: 20px;
            margin: 20px 0;
        }
        .level {
            font-size: 18px;
            margin: 10px 0;
        }
        .instructions {
            margin: 20px 0;
            color: #ccc;
        }
        .feedback {
            margin: 20px 0;
            font-size: 18px;
            min-height: 27px;
        }
        .ingredient-options {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .ingredient-option {
            width: 50px;
            height: 50px;
            background: #444;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
        }
        .ingredient-option:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Patupat Pattern Game</h1>
        <p>Recreate the weaving pattern used to make traditional Patupat!</p>
        
        <div class="level">Level: <span id="level">1</span>/5</div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="feedback" id="feedback"></div>
        
        <div class="instructions" id="instructions">Memorize the pattern...</div>
        
        <h3>Pattern to memorize:</h3>
        <div class="pattern-display" id="patternDisplay"></div>
        
        <h3>Your pattern:</h3>
        <div class="player-pattern" id="playerPattern"></div>
        
        <div class="ingredient-options" id="ingredientOptions"></div>
        
        <div class="controls">
            <button class="btn" id="startBtn" onclick="startGame()">Start Game</button>
            <button class="btn" id="checkBtn" onclick="checkPattern()" disabled>Check Pattern</button>
            <button class="btn" onclick="resetGame()">Reset</button>
            <button class="btn" onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        const ingredients = ['🍚', '🥥', '🍃', '🎋', '🟫', '🟨'];
        let currentLevel = 1;
        let score = 0;
        let pattern = [];
        let playerPattern = [];
        let showingPattern = false;
        let playerTurn = false;
        
        function generatePattern() {
            pattern = [];
            const patternLength = currentLevel + 2;
            
            for (let i = 0; i < patternLength; i++) {
                const randomIndex = Math.floor(Math.random() * ingredients.length);
                pattern.push(ingredients[randomIndex]);
            }
        }
        
        function displayPattern() {
            const display = document.getElementById('patternDisplay');
            display.innerHTML = '';
            
            pattern.forEach((ingredient, index) => {
                const element = document.createElement('div');
                element.className = 'pattern-piece';
                element.textContent = ingredient;
                display.appendChild(element);
            });
        }
        
        function showPattern() {
            showingPattern = true;
            playerTurn = false;
            document.getElementById('instructions').textContent = 'Memorize the pattern...';
            document.getElementById('startBtn').disabled = true;
            document.getElementById('checkBtn').disabled = true;
            
            const displayElements = document.querySelectorAll('#patternDisplay .pattern-piece');
            
            let delay = 0;
            displayElements.forEach((element, index) => {
                setTimeout(() => {
                    element.classList.add('active');
                }, delay);
                
                setTimeout(() => {
                    element.classList.remove('active');
                }, delay + 800);
                
                delay += 1000;
            });
            
            setTimeout(() => {
                showingPattern = false;
                playerTurn = true;
                document.getElementById('instructions').textContent = 'Your turn! Recreate the pattern.';
                setupPlayerInput();
            }, delay);
        }
        
        function setupPlayerInput() {
            const playerDisplay = document.getElementById('playerPattern');
            playerDisplay.innerHTML = '';
            playerPattern = [];
            
            // Create empty slots for player input
            for (let i = 0; i < pattern.length; i++) {
                const slot = document.createElement('div');
                slot.className = 'pattern-piece';
                slot.textContent = '?';
                slot.dataset.index = i;
                playerDisplay.appendChild(slot);
            }
            
            // Create ingredient options
            const optionsContainer = document.getElementById('ingredientOptions');
            optionsContainer.innerHTML = '';
            
            ingredients.forEach(ingredient => {
                const option = document.createElement('div');
                option.className = 'ingredient-option';
                option.textContent = ingredient;
                option.addEventListener('click', () => {
                    if (playerTurn && playerPattern.length < pattern.length) {
                        const nextIndex = playerPattern.length;
                        playerPattern.push(ingredient);
                        
                        // Update display
                        const playerSlots = document.querySelectorAll('#playerPattern .pattern-piece');
                        playerSlots[nextIndex].textContent = ingredient;
                        
                        // Enable check button when pattern is complete
                        if (playerPattern.length === pattern.length) {
                            document.getElementById('checkBtn').disabled = false;
                        }
                    }
                });
                optionsContainer.appendChild(option);
            });
            
            document.getElementById('checkBtn').disabled = true;
        }
        
        function checkPattern() {
            playerTurn = false;
            document.getElementById('checkBtn').disabled = true;
            
            let correct = true;
            const playerSlots = document.querySelectorAll('#playerPattern .pattern-piece');
            
            for (let i = 0; i < pattern.length; i++) {
                if (playerPattern[i] === pattern[i]) {
                    playerSlots[i].classList.add('correct');
                } else {
                    playerSlots[i].classList.add('incorrect');
                    correct = false;
                }
            }
            
            if (correct) {
                document.getElementById('feedback').textContent = 'Correct! Well done!';
                document.getElementById('feedback').style.color = '#4CAF50';
                
                // Calculate score
                const levelBonus = currentLevel * 10;
                const lengthBonus = pattern.length * 5;
                score += levelBonus + lengthBonus;
                document.getElementById('score').textContent = score;
                
                setTimeout(() => {
                    if (currentLevel < 5) {
                        currentLevel++;
                        document.getElementById('level').textContent = currentLevel;
                        document.getElementById('feedback').textContent = '';
                        startGame();
                    } else {
                        document.getElementById('feedback').textContent = 'Congratulations! You completed all levels!';
                        document.getElementById('startBtn').disabled = true;
                    }
                }, 2000);
            } else {
                document.getElementById('feedback').textContent = 'Incorrect pattern. Try again!';
                document.getElementById('feedback').style.color = '#f44336';
                
                setTimeout(() => {
                    playerPattern = [];
                    setupPlayerInput();
                    playerTurn = true;
                    document.getElementById('feedback').textContent = '';
                }, 2000);
            }
        }
        
        function startGame() {
            generatePattern();
            displayPattern();
            playerPattern = [];
            document.getElementById('startBtn').disabled = true;
            
            setTimeout(() => {
                showPattern();
            }, 1000);
        }
        
        function resetGame() {
            currentLevel = 1;
            score = 0;
            document.getElementById('level').textContent = currentLevel;
            document.getElementById('score').textContent = score;
            document.getElementById('feedback').textContent = '';
            document.getElementById('startBtn').disabled = false;
            document.getElementById('checkBtn').disabled = true;
            
            const display = document.getElementById('patternDisplay');
            display.innerHTML = '';
            
            const playerDisplay = document.getElementById('playerPattern');
            playerDisplay.innerHTML = '';
            
            const optionsContainer = document.getElementById('ingredientOptions');
            optionsContainer.innerHTML = '';
        }
        
        // Initialize game
        resetGame();
    </script>
</body>
</html>