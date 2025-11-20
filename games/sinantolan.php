<?php
// games/sinantolan.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sinantolan Word Search</title>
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
        .word-search-grid {
            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 2px;
            margin: 20px auto;
            width: 400px;
        }
        .cell {
            width: 36px;
            height: 36px;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            user-select: none;
        }
        .cell.selected {
            background: #e50914;
        }
        .cell.found {
            background: #4CAF50;
        }
        .word-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .word {
            padding: 5px 10px;
            background: #444;
            border-radius: 5px;
        }
        .word.found {
            background: #4CAF50;
            text-decoration: line-through;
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
        .score {
            font-size: 20px;
            margin: 20px 0;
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
        <h1>Sinantolan Word Search</h1>
        <p>Find words related to Sinantolan and Pangasinan cuisine!</p>
        
        <div class="score">Words Found: <span id="wordsFound">0</span>/<span id="totalWords">0</span></div>
        <div class="feedback" id="feedback"></div>
        <div class="instructions">Click and drag to select words. Words can be horizontal, vertical, or diagonal.</div>
        
        <div class="word-search-grid" id="wordSearchGrid"></div>
        
        <div class="word-list" id="wordList"></div>
        
        <button class="btn" onclick="checkSelection()">Check Selection</button>
        <button class="btn" onclick="showSolution()">Show Solution</button>
        <button class="btn" onclick="resetGame()">New Puzzle</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const words = [
            "SINANTOLAN",
            "SANTOL",
            "COCONUT",
            "PANGASINAN",
            "VIAND",
            "SOUR",
            "SAUTE",
            "GARLIC",
            "ONION",
            "CHILI"
        ];
        
        const gridSize = 10;
        let grid = [];
        let selectedCells = [];
        let isSelecting = false;
        let wordsFound = 0;
        
        function createGrid() {
            // Initialize empty grid
            grid = Array(gridSize).fill().map(() => Array(gridSize).fill(''));
            
            // Place words in the grid
            words.forEach(word => {
                placeWord(word);
            });
            
            // Fill remaining cells with random letters
            fillEmptyCells();
            
            // Display the grid
            displayGrid();
            
            // Display word list
            displayWordList();
            
            // Reset counters
            wordsFound = 0;
            document.getElementById('wordsFound').textContent = wordsFound;
            document.getElementById('totalWords').textContent = words.length;
        }
        
        function placeWord(word) {
            const directions = [
                [0, 1],   // Horizontal
                [1, 0],   // Vertical
                [1, 1],   // Diagonal down-right
                [1, -1]   // Diagonal down-left
            ];
            
            let placed = false;
            let attempts = 0;
            
            while (!placed && attempts < 100) {
                attempts++;
                
                // Choose random direction
                const direction = directions[Math.floor(Math.random() * directions.length)];
                const [dx, dy] = direction;
                
                // Choose random starting position
                const startX = Math.floor(Math.random() * gridSize);
                const startY = Math.floor(Math.random() * gridSize);
                
                // Check if word fits
                let fits = true;
                for (let i = 0; i < word.length; i++) {
                    const x = startX + i * dx;
                    const y = startY + i * dy;
                    
                    if (x < 0 || x >= gridSize || y < 0 || y >= gridSize || 
                        (grid[x][y] !== '' && grid[x][y] !== word[i])) {
                        fits = false;
                        break;
                    }
                }
                
                // Place the word if it fits
                if (fits) {
                    for (let i = 0; i < word.length; i++) {
                        const x = startX + i * dx;
                        const y = startY + i * dy;
                        grid[x][y] = word[i];
                    }
                    placed = true;
                }
            }
        }
        
        function fillEmptyCells() {
            const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            
            for (let i = 0; i < gridSize; i++) {
                for (let j = 0; j < gridSize; j++) {
                    if (grid[i][j] === '') {
                        grid[i][j] = letters[Math.floor(Math.random() * letters.length)];
                    }
                }
            }
        }
        
        function displayGrid() {
            const container = document.getElementById('wordSearchGrid');
            container.innerHTML = '';
            
            for (let i = 0; i < gridSize; i++) {
                for (let j = 0; j < gridSize; j++) {
                    const cell = document.createElement('div');
                    cell.className = 'cell';
                    cell.textContent = grid[i][j];
                    cell.dataset.row = i;
                    cell.dataset.col = j;
                    
                    cell.addEventListener('mousedown', startSelection);
                    cell.addEventListener('mouseenter', continueSelection);
                    cell.addEventListener('mouseup', endSelection);
                    
                    container.appendChild(cell);
                }
            }
        }
        
        function displayWordList() {
            const container = document.getElementById('wordList');
            container.innerHTML = '';
            
            words.forEach(word => {
                const wordElement = document.createElement('div');
                wordElement.className = 'word';
                wordElement.textContent = word;
                wordElement.dataset.word = word;
                container.appendChild(wordElement);
            });
        }
        
        function startSelection(e) {
            isSelecting = true;
            selectedCells = [e.target];
            e.target.classList.add('selected');
        }
        
        function continueSelection(e) {
            if (!isSelecting) return;
            
            const cell = e.target;
            if (!selectedCells.includes(cell)) {
                selectedCells.push(cell);
                cell.classList.add('selected');
            }
        }
        
        function endSelection() {
            isSelecting = false;
        }
        
        function checkSelection() {
            if (selectedCells.length < 2) {
                document.getElementById('feedback').textContent = 'Please select at least 2 letters.';
                return;
            }
            
            // Get the selected word
            const selectedWord = selectedCells.map(cell => cell.textContent).join('');
            
            // Check if it matches any word in the list (forward or backward)
            let foundWord = null;
            let foundIndex = -1;
            
            for (let i = 0; i < words.length; i++) {
                const word = words[i];
                if (selectedWord === word || selectedWord === word.split('').reverse().join('')) {
                    foundWord = word;
                    foundIndex = i;
                    break;
                }
            }
            
            if (foundWord) {
                // Mark cells as found
                selectedCells.forEach(cell => {
                    cell.classList.remove('selected');
                    cell.classList.add('found');
                });
                
                // Mark word in list as found
                const wordElements = document.querySelectorAll('.word');
                wordElements[foundIndex].classList.add('found');
                
                // Update score
                wordsFound++;
                document.getElementById('wordsFound').textContent = wordsFound;
                
                document.getElementById('feedback').textContent = `Found: ${foundWord}!`;
                document.getElementById('feedback').style.color = '#4CAF50';
                
                // Check if all words are found
                if (wordsFound === words.length) {
                    setTimeout(() => {
                        document.getElementById('feedback').textContent = 'Congratulations! You found all the words!';
                    }, 500);
                }
            } else {
                document.getElementById('feedback').textContent = 'Not a valid word. Try again!';
                document.getElementById('feedback').style.color = '#f44336';
                
                // Clear selection
                selectedCells.forEach(cell => {
                    cell.classList.remove('selected');
                });
                selectedCells = [];
            }
        }
        
        function showSolution() {
            const cells = document.querySelectorAll('.cell');
            cells.forEach(cell => {
                cell.classList.remove('selected');
            });
            
            // This would typically highlight all words in the grid
            // For simplicity, we'll just mark all words as found
            words.forEach((word, index) => {
                const wordElements = document.querySelectorAll('.word');
                wordElements[index].classList.add('found');
            });
            
            wordsFound = words.length;
            document.getElementById('wordsFound').textContent = wordsFound;
            document.getElementById('feedback').textContent = 'All words revealed!';
        }
        
        function resetGame() {
            selectedCells = [];
            isSelecting = false;
            document.getElementById('feedback').textContent = '';
            createGrid();
        }
        
        // Initialize game
        createGrid();
    </script>
</body>
</html>