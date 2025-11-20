<?php
// games/bagoong.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bagoong Isda Memory Game</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #1a1a1a;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .game-container {
            max-width: 800px;
            margin: 0 auto;
            background: #2a2a2a;
            padding: 20px;
            border-radius: 10px;
        }
        .memory-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            margin: 20px 0;
        }
        .card {
            height: 100px;
            background: #e50914;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            transform-style: preserve-3d;
            transition: transform 0.5s;
        }
        .card.flipped {
            transform: rotateY(180deg);
            background: #333;
        }
        .card.matched {
            background: #4CAF50;
            cursor: default;
        }
        .stats {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 18px;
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
        .level {
            margin: 20px 0;
            font-size: 20px;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Bagoong Isda Memory Game</h1>
        <p>Match the fish and ingredients used in making Bagoong Isda!</p>
        
        <div class="level">Level: <span id="level">1</span>/3</div>
        <div class="stats">
            <div>Moves: <span id="moves">0</span></div>
            <div>Pairs Found: <span id="pairs">0</span>/<span id="totalPairs">0</span></div>
            <div>Time: <span id="timer">0</span>s</div>
        </div>
        
        <div class="memory-grid" id="memoryGrid"></div>
        
        <button class="btn" onclick="resetGame()">Reset Game</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const levels = [
            {
                pairs: 6,
                items: ['🐟', '🧂', '🌶️', '🍚', '🧄', '🍋']
            },
            {
                pairs: 8,
                items: ['🐟', '🧂', '🌶️', '🍚', '🧄', '🍋', '🥬', '🍅']
            },
            {
                pairs: 10,
                items: ['🐟', '🧂', '🌶️', '🍚', '🧄', '🍋', '🥬', '🍅', '🥕', '🧅']
            }
        ];
        
        let currentLevel = 0;
        let moves = 0;
        let pairsFound = 0;
        let timer = 0;
        let timerInterval;
        let flippedCards = [];
        let canFlip = true;
        
        function initGame() {
            const grid = document.getElementById('memoryGrid');
            grid.innerHTML = '';
            
            const level = levels[currentLevel];
            document.getElementById('level').textContent = currentLevel + 1;
            document.getElementById('totalPairs').textContent = level.pairs;
            
            // Create pairs
            let items = [];
            for (let i = 0; i < level.pairs; i++) {
                items.push(level.items[i]);
                items.push(level.items[i]);
            }
            
            // Shuffle items
            const shuffled = items.sort(() => Math.random() - 0.5);
            
            // Create cards
            shuffled.forEach((item, index) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.dataset.index = index;
                card.dataset.item = item;
                card.innerHTML = '?';
                card.addEventListener('click', flipCard);
                grid.appendChild(card);
            });
            
            // Adjust grid columns based on level
            grid.style.gridTemplateColumns = `repeat(${Math.ceil(Math.sqrt(level.pairs * 2))}, 1fr)`;
            
            startTimer();
        }
        
        function flipCard() {
            if (!canFlip || this.classList.contains('flipped') || this.classList.contains('matched')) {
                return;
            }
            
            this.classList.add('flipped');
            this.innerHTML = this.dataset.item;
            flippedCards.push(this);
            
            if (flippedCards.length === 2) {
                canFlip = false;
                moves++;
                document.getElementById('moves').textContent = moves;
                
                setTimeout(checkMatch, 500);
            }
        }
        
        function checkMatch() {
            const [card1, card2] = flippedCards;
            
            if (card1.dataset.item === card2.dataset.item) {
                card1.classList.add('matched');
                card2.classList.add('matched');
                pairsFound++;
                document.getElementById('pairs').textContent = pairsFound;
                
                if (pairsFound === levels[currentLevel].pairs) {
                    clearInterval(timerInterval);
                    setTimeout(() => {
                        if (currentLevel < levels.length - 1) {
                            currentLevel++;
                            moves = 0;
                            pairsFound = 0;
                            flippedCards = [];
                            canFlip = true;
                            document.getElementById('moves').textContent = moves;
                            document.getElementById('pairs').textContent = pairsFound;
                            initGame();
                        } else {
                            alert(`Congratulations! You completed all levels in ${timer} seconds with ${moves} total moves!`);
                        }
                    }, 500);
                }
            } else {
                card1.classList.remove('flipped');
                card2.classList.remove('flipped');
                card1.innerHTML = '?';
                card2.innerHTML = '?';
            }
            
            flippedCards = [];
            canFlip = true;
        }
        
        function startTimer() {
            timer = 0;
            clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timer++;
                document.getElementById('timer').textContent = timer;
            }, 1000);
        }
        
        function resetGame() {
            currentLevel = 0;
            moves = 0;
            pairsFound = 0;
            flippedCards = [];
            canFlip = true;
            document.getElementById('moves').textContent = moves;
            document.getElementById('pairs').textContent = pairsFound;
            clearInterval(timerInterval);
            initGame();
        }
        
        // Initialize game
        initGame();
    </script>
</body>
</html>