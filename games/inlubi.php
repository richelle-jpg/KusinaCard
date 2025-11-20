<?php
// games/inlubi.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inlubi Puzzle Game</title>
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
        .puzzle-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 5px;
            margin: 20px auto;
            width: 300px;
            height: 300px;
        }
        .puzzle-piece {
            width: 100px;
            height: 100px;
            background-size: 300px 300px;
            cursor: pointer;
            border: 1px solid #444;
        }
        .puzzle-piece.empty {
            background: #333;
            border: 1px dashed #666;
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
        .moves, .timer {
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
        .correct { color: #4CAF50; }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Inlubi Puzzle Game</h1>
        <p>Solve the puzzle to reveal the delicious Inlubi dessert!</p>
        
        <div class="moves">Moves: <span id="moves">0</span></div>
        <div class="timer">Time: <span id="timer">0</span>s</div>
        <div class="feedback" id="feedback"></div>
        <div class="instructions">Click on pieces next to the empty space to move them</div>
        
        <div class="puzzle-container" id="puzzleContainer"></div>
        
        <div class="controls">
            <button class="btn" onclick="shufflePuzzle()">Shuffle</button>
            <button class="btn" onclick="resetGame()">Reset</button>
            <button class="btn" onclick="window.close()">Close</button>
        </div>
    </div>

    <script>
        const puzzleSize = 3;
        let moves = 0;
        let timer = 0;
        let timerInterval;
        let emptyIndex = 8; // Last piece is empty
        let puzzleSolved = false;
        
        // Create puzzle pieces
        function createPuzzle() {
            const container = document.getElementById('puzzleContainer');
            container.innerHTML = '';
            
            for (let i = 0; i < puzzleSize * puzzleSize; i++) {
                const piece = document.createElement('div');
                piece.className = 'puzzle-piece';
                piece.dataset.index = i;
                
                if (i === emptyIndex) {
                    piece.classList.add('empty');
                    piece.innerHTML = '';
                } else {
                    // Calculate background position for each piece
                    const row = Math.floor(i / puzzleSize);
                    const col = i % puzzleSize;
                    const bgX = -col * 100;
                    const bgY = -row * 100;
                    
                    piece.style.backgroundImage = "url('games/img/Inlubi.png')";
                    piece.style.backgroundPosition = `${bgX}px ${bgY}px`;
                    piece.addEventListener('click', () => movePiece(i));
                }
                
                container.appendChild(piece);
            }
        }
        
        // Check if a piece can move (adjacent to empty space)
        function canMove(index) {
            const emptyRow = Math.floor(emptyIndex / puzzleSize);
            const emptyCol = emptyIndex % puzzleSize;
            const pieceRow = Math.floor(index / puzzleSize);
            const pieceCol = index % puzzleSize;
            
            // Check if adjacent (up, down, left, right)
            return (
                (Math.abs(emptyRow - pieceRow) === 1 && emptyCol === pieceCol) ||
                (Math.abs(emptyCol - pieceCol) === 1 && emptyRow === pieceRow)
            );
        }
        
        // Move a puzzle piece
        function movePiece(index) {
            if (puzzleSolved || !canMove(index)) return;
            
            // Swap the piece with the empty space
            const pieces = document.querySelectorAll('.puzzle-piece');
            const tempHTML = pieces[index].innerHTML;
            const tempBG = pieces[index].style.backgroundImage;
            const tempPos = pieces[index].style.backgroundPosition;
            
            pieces[index].innerHTML = pieces[emptyIndex].innerHTML;
            pieces[index].style.backgroundImage = pieces[emptyIndex].style.backgroundImage;
            pieces[index].style.backgroundPosition = pieces[emptyIndex].style.backgroundPosition;
            pieces[index].classList.add('empty');
            pieces[index].removeEventListener('click', () => movePiece(index));
            
            pieces[emptyIndex].innerHTML = tempHTML;
            pieces[emptyIndex].style.backgroundImage = tempBG;
            pieces[emptyIndex].style.backgroundPosition = tempPos;
            pieces[emptyIndex].classList.remove('empty');
            pieces[emptyIndex].addEventListener('click', () => movePiece(emptyIndex));
            
            // Update empty index
            emptyIndex = index;
            
            // Update moves
            moves++;
            document.getElementById('moves').textContent = moves;
            
            // Check if puzzle is solved
            checkSolution();
        }
        
        // Check if the puzzle is solved
        function checkSolution() {
            const pieces = document.querySelectorAll('.puzzle-piece:not(.empty)');
            let solved = true;
            
            for (let i = 0; i < pieces.length; i++) {
                if (parseInt(pieces[i].dataset.index) !== i) {
                    solved = false;
                    break;
                }
            }
            
            if (solved) {
                puzzleSolved = true;
                clearInterval(timerInterval);
                
                // Show complete image
                const container = document.getElementById('puzzleContainer');
                container.innerHTML = '';
                const completeImage = document.createElement('div');
                completeImage.style.backgroundImage = "url('games/img/Inlubi.png')";
                completeImage.style.backgroundSize = 'cover';
                completeImage.style.width = '300px';
                completeImage.style.height = '300px';
                completeImage.style.margin = '0 auto';
                completeImage.style.borderRadius = '10px';
                container.appendChild(completeImage);
                
                document.getElementById('feedback').textContent = 
                    `Congratulations! You solved the Inlubi puzzle in ${timer} seconds with ${moves} moves!`;
                document.getElementById('feedback').className = 'feedback correct';
            }
        }
        
        // Shuffle the puzzle
        function shufflePuzzle() {
            if (puzzleSolved) return;
            
            // Perform many random moves to shuffle
            for (let i = 0; i < 100; i++) {
                const pieces = document.querySelectorAll('.puzzle-piece:not(.empty)');
                const movablePieces = Array.from(pieces).filter(piece => 
                    canMove(parseInt(piece.dataset.index))
                );
                
                if (movablePieces.length > 0) {
                    const randomIndex = Math.floor(Math.random() * movablePieces.length);
                    const pieceIndex = parseInt(movablePieces[randomIndex].dataset.index);
                    movePiece(pieceIndex);
                }
            }
            
            // Reset moves counter after shuffle
            moves = 0;
            document.getElementById('moves').textContent = moves;
        }
        
        // Start the timer
        function startTimer() {
            timer = 0;
            clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timer++;
                document.getElementById('timer').textContent = timer;
            }, 1000);
        }
        
        // Reset the game
        function resetGame() {
            moves = 0;
            puzzleSolved = false;
            emptyIndex = 8;
            document.getElementById('moves').textContent = moves;
            document.getElementById('feedback').textContent = '';
            createPuzzle();
            startTimer();
        }
        
        // Initialize the game
        createPuzzle();
        startTimer();
    </script>
</body>
</html>