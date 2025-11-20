<?php
// games/pigar-pigar.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pigar-Pigar Memory Game</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #1a1a1a;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .game-container {
            max-width: 600px;
            width: 90%;
            margin: 0 auto;
            background: #2a2a2a;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }
        h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }
        p {
            font-size: 1rem;
            margin-bottom: 20px;
            color: #ccc;
        }
        .stats {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        .memory-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(70px, 1fr));
            gap: 10px;
            margin: 20px 0;
        }
        .card {
            background: #e50914;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            cursor: pointer;
            transition: all 0.4s ease;
            aspect-ratio: 1 / 1;
            user-select: none;
        }
        .card.flipped {
            background: #333;
            transform: rotateY(180deg);
        }
        .card.matched {
            background: #4CAF50;
            cursor: default;
        }
        .btn {
            background: #e50914;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1rem;
            margin: 5px;
            width: 48%;
        }
        .btn:hover {
            background: #b00710;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .game-container {
                padding: 15px;
            }
            h1 {
                font-size: 1.5rem;
            }
            p {
                font-size: 0.95rem;
            }
            .btn {
                width: 100%;
                margin: 8px 0;
            }
        }
        @media (max-width: 480px) {
            .memory-grid {
                grid-template-columns: repeat(auto-fit, minmax(60px, 1fr));
                gap: 8px;
            }
            .card {
                font-size: 1.5rem;
            }
            .stats {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Pigar-Pigar Memory Game</h1>
        <p>Match the ingredients to make the perfect Pigar-Pigar!</p>
        
        <div class="stats">
            <div>Moves: <span id="moves">0</span></div>
            <div>Pairs Found: <span id="pairs">0</span>/8</div>
            <div>Time: <span id="timer">0</span>s</div>
        </div>
        
        <div class="memory-grid" id="memoryGrid"></div>
        
        <div>
            <button class="btn" onclick="resetGame()">Reset Game</button>
            <button class="btn" onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        const ingredients = [
            '🥩', '🥬', '🧅', '🍶', '🧄', '🌶️', '🧂', '🍋',
            '🥩', '🥬', '🧅', '🍶', '🧄', '🌶️', '🧂', '🍋'
        ];
        
        let moves = 0;
        let pairsFound = 0;
        let timer = 0;
        let timerInterval;
        let flippedCards = [];
        let canFlip = true;
        
        function initGame() {
            const grid = document.getElementById('memoryGrid');
            grid.innerHTML = '';
            
            // Shuffle ingredients
            const shuffled = [...ingredients].sort(() => Math.random() - 0.5);
            
            shuffled.forEach((ingredient, index) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.dataset.index = index;
                card.dataset.ingredient = ingredient;
                card.innerHTML = '?';
                card.addEventListener('click', flipCard);
                grid.appendChild(card);
            });
            
            startTimer();
        }
        
        function flipCard() {
            if (!canFlip || this.classList.contains('flipped') || this.classList.contains('matched')) return;
            
            this.classList.add('flipped');
            this.innerHTML = this.dataset.ingredient;
            flippedCards.push(this);
            
            if (flippedCards.length === 2) {
                canFlip = false;
                moves++;
                document.getElementById('moves').textContent = moves;
                setTimeout(checkMatch, 600);
            }
        }
        
        function checkMatch() {
            const [card1, card2] = flippedCards;
            
            if (card1.dataset.ingredient === card2.dataset.ingredient) {
                card1.classList.add('matched');
                card2.classList.add('matched');
                pairsFound++;
                document.getElementById('pairs').textContent = pairsFound;
                
                if (pairsFound === 8) {
                    clearInterval(timerInterval);
                    setTimeout(() => {
                        alert(`🎉 Congratulations! You finished in ${timer}s with ${moves} moves!`);
                    }, 300);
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
            moves = 0;
            pairsFound = 0;
            flippedCards = [];
            canFlip = true;
            document.getElementById('moves').textContent = moves;
            document.getElementById('pairs').textContent = pairsFound;
            clearInterval(timerInterval);
            initGame();
        }
        
        // Initialize the game
        initGame();
    </script>
</body>
</html>
