<?php
// games/pinakbet.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pinakbet Matching Game</title>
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
        .matching-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            margin: 20px 0;
        }
        .card {
            height: 100px;
            background: #333;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transform-style: preserve-3d;
            transition: transform 0.5s;
            position: relative;
        }
        .card.flipped {
            transform: rotateY(180deg);
        }
        .card .front, .card .back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
        .card .front {
            background: #e50914;
            transform: rotateY(180deg);
        }
        .card .back {
            background: #444;
        }
        .card.matched {
            cursor: default;
        }
        .card.matched .front {
            background: #4CAF50;
        }
        .emoji {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .name {
            font-size: 12px;
            text-align: center;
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
        .instructions {
            margin: 20px 0;
            color: #ccc;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Pinakbet Matching Game</h1>
        <p>Match the vegetables and ingredients used in Pinakbet!</p>
        
        <div class="stats">
            <div>Moves: <span id="moves">0</span></div>
            <div>Pairs Found: <span id="pairs">0</span>/9</div>
            <div>Time: <span id="timer">0</span>s</div>
        </div>
        
        <div class="instructions">Find all matching pairs of Pinakbet ingredients</div>
        
        <div class="matching-grid" id="matchingGrid"></div>
        
        <button class="btn" onclick="resetGame()">Reset Game</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const ingredients = [
            { emoji: '🍆', name: 'Eggplant' },
            { emoji: '🥒', name: 'Bitter Melon' },
            { emoji: '🥬', name: 'Leafy Greens' },
            { emoji: '🫘', name: 'String Beans' },
            { emoji: '🎃', name: 'Squash' },
            { emoji: '🍅', name: 'Tomato' },
            { emoji: '🧅', name: 'Onion' },
            { emoji: '🧄', name: 'Garlic' },
            { emoji: '🐟', name: 'Bagoong' }
        ];
        
        let moves = 0;
        let pairsFound = 0;
        let timer = 0;
        let timerInterval;
        let flippedCards = [];
        let canFlip = true;
        
        function initGame() {
            const grid = document.getElementById('matchingGrid');
            grid.innerHTML = '';
            
            // Create pairs
            let cards = [];
            ingredients.forEach(ingredient => {
                cards.push(ingredient);
                cards.push(ingredient);
            });
            
            // Shuffle cards
            const shuffled = cards.sort(() => Math.random() - 0.5);
            
            // Create card elements
            shuffled.forEach((ingredient, index) => {
                const card = document.createElement('div');
                card.className = 'card';
                card.dataset.index = index;
                
                card.innerHTML = `
                    <div class="front">
                        <div class="emoji">${ingredient.emoji}</div>
                        <div class="name">${ingredient.name}</div>
                    </div>
                    <div class="back">
                        <div class="emoji">?</div>
                        <div class="name">Pinakbet</div>
                    </div>
                `;
                
                card.addEventListener('click', () => flipCard(card, ingredient));
                grid.appendChild(card);
            });
            
            startTimer();
        }
        
        function flipCard(card, ingredient) {
            if (!canFlip || card.classList.contains('flipped') || card.classList.contains('matched')) {
                return;
            }
            
            card.classList.add('flipped');
            flippedCards.push({ card, ingredient });
            
            if (flippedCards.length === 2) {
                canFlip = false;
                moves++;
                document.getElementById('moves').textContent = moves;
                
                setTimeout(checkMatch, 500);
            }
        }
        
        function checkMatch() {
            const [card1, card2] = flippedCards;
            
            if (card1.ingredient === card2.ingredient) {
                card1.card.classList.add('matched');
                card2.card.classList.add('matched');
                pairsFound++;
                document.getElementById('pairs').textContent = pairsFound;
                
                if (pairsFound === ingredients.length) {
                    clearInterval(timerInterval);
                    setTimeout(() => {
                        alert(`Congratulations! You found all Pinakbet ingredients in ${timer} seconds with ${moves} moves!`);
                    }, 500);
                }
            } else {
                card1.card.classList.remove('flipped');
                card2.card.classList.remove('flipped');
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
        
        // Initialize game
        initGame();
    </script>
</body>
</html>