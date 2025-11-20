<?php
// games/sisig.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bangus Sisig Sequence Game</title>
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
        .sequence-display, .player-sequence {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
            min-height: 80px;
        }
        .ingredient {
            width: 60px;
            height: 60px;
            background: #333;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .ingredient.active {
            background: #e50914;
        }
        .ingredient.correct {
            background: #4CAF50;
        }
        .ingredient.incorrect {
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
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Bangus Sisig Sequence Game</h1>
        <p>Memorize and repeat the cooking sequence for perfect Bangus Sisig!</p>
        
        <div class="level">Level: <span id="level">1</span></div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="feedback" id="feedback"></div>
        
        <div class="instructions" id="instructions">Watch the sequence carefully...</div>
        
        <h3>Sequence to memorize:</h3>
        <div class="sequence-display" id="sequenceDisplay"></div>
        
        <h3>Your turn:</h3>
        <div class="player-sequence" id="playerSequence"></div>
        
        <div class="controls">
            <button class="btn" id="startBtn" onclick="startGame()">Start Game</button>
            <button class="btn" id="repeatBtn" onclick="repeatSequence()" disabled>Repeat Sequence</button>
            <button class="btn" onclick="resetGame()">Reset</button>
            <button class="btn" onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        const ingredients = ['🐟', '🧅', '🌶️', '🍋', '🧄', '🥬'];
        let currentLevel = 1;
        let score = 0;
        let sequence = [];
        let playerSequence = [];
        let showingSequence = false;
        let playerTurn = false;
        
        function generateSequence() {
            sequence = [];
            for (let i = 0; i < currentLevel + 2; i++) {
                const randomIndex = Math.floor(Math.random() * ingredients.length);
                sequence.push(ingredients[randomIndex]);
            }
        }
        
        function displaySequence() {
            const display = document.getElementById('sequenceDisplay');
            display.innerHTML = '';
            
            sequence.forEach((ingredient, index) => {
                const element = document.createElement('div');
                element.className = 'ingredient';
                element.textContent = ingredient;
                display.appendChild(element);
            });
        }
        
        function showSequence() {
            showingSequence = true;
            playerTurn = false;
            document.getElementById('instructions').textContent = 'Watch the sequence carefully...';
            document.getElementById('startBtn').disabled = true;
            document.getElementById('repeatBtn').disabled = true;
            
            const displayElements = document.querySelectorAll('#sequenceDisplay .ingredient');
            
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
                showingSequence = false;
                playerTurn = true;
                document.getElementById('instructions').textContent = 'Your turn! Click the ingredients in the correct order.';
                setupPlayerInput();
            }, delay);
        }
        
        function setupPlayerInput() {
            const playerDisplay = document.getElementById('playerSequence');
            playerDisplay.innerHTML = '';
            
            // Create empty slots for player input
            for (let i = 0; i < sequence.length; i++) {
                const slot = document.createElement('div');
                slot.className = 'ingredient';
                slot.textContent = '?';
                slot.dataset.index = i;
                slot.addEventListener('click', () => playerInput(i));
                playerDisplay.appendChild(slot);
            }
            
            // Create ingredient options
            const optionsContainer = document.createElement('div');
            optionsContainer.style.display = 'flex';
            optionsContainer.style.justifyContent = 'center';
            optionsContainer.style.gap = '10px';
            optionsContainer.style.marginTop = '20px';
            
            ingredients.forEach(ingredient => {
                const option = document.createElement('div');
                option.className = 'ingredient';
                option.textContent = ingredient;
                option.style.cursor = 'pointer';
                option.addEventListener('click', () => {
                    if (playerTurn && playerSequence.length < sequence.length) {
                        const nextIndex = playerSequence.length;
                        playerSequence.push(ingredient);
                        
                        // Update display
                        const playerSlots = document.querySelectorAll('#playerSequence .ingredient');
                        playerSlots[nextIndex].textContent = ingredient;
                        
                        // Check if sequence is complete
                        if (playerSequence.length === sequence.length) {
                            checkSequence();
                        }
                    }
                });
                optionsContainer.appendChild(option);
            });
            
            playerDisplay.appendChild(optionsContainer);
            
            document.getElementById('repeatBtn').disabled = false;
        }
        
        function playerInput(index) {
            if (!playerTurn || playerSequence.length !== index) return;
            
            // This function is now handled by the ingredient options
        }
        
        function checkSequence() {
            playerTurn = false;
            document.getElementById('repeatBtn').disabled = true;
            
            let correct = true;
            const playerSlots = document.querySelectorAll('#playerSequence .ingredient');
            
            for (let i = 0; i < sequence.length; i++) {
                if (playerSequence[i] === sequence[i]) {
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
                const lengthBonus = sequence.length * 5;
                score += levelBonus + lengthBonus;
                document.getElementById('score').textContent = score;
                
                setTimeout(() => {
                    currentLevel++;
                    document.getElementById('level').textContent = currentLevel;
                    document.getElementById('feedback').textContent = '';
                    startGame();
                }, 2000);
            } else {
                document.getElementById('feedback').textContent = 'Incorrect sequence. Try again!';
                document.getElementById('feedback').style.color = '#f44336';
                
                setTimeout(() => {
                    playerSequence = [];
                    setupPlayerInput();
                    playerTurn = true;
                    document.getElementById('feedback').textContent = '';
                }, 2000);
            }
        }
        
        function startGame() {
            generateSequence();
            displaySequence();
            playerSequence = [];
            document.getElementById('startBtn').disabled = true;
            
            setTimeout(() => {
                showSequence();
            }, 1000);
        }
        
        function repeatSequence() {
            if (!showingSequence && playerTurn) {
                showSequence();
            }
        }
        
        function resetGame() {
            currentLevel = 1;
            score = 0;
            document.getElementById('level').textContent = currentLevel;
            document.getElementById('score').textContent = score;
            document.getElementById('feedback').textContent = '';
            document.getElementById('startBtn').disabled = false;
            document.getElementById('repeatBtn').disabled = true;
            
            const display = document.getElementById('sequenceDisplay');
            display.innerHTML = '';
            
            const playerDisplay = document.getElementById('playerSequence');
            playerDisplay.innerHTML = '';
        }
        
        // Initialize game
        resetGame();
    </script>
</body>
</html>