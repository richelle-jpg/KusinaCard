<?php
// games/kaleskes.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kaleskes Word Scramble</title>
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
        .scrambled-word {
            font-size: 32px;
            letter-spacing: 10px;
            margin: 30px 0;
            background: #333;
            padding: 20px;
            border-radius: 10px;
        }
        .hint {
            margin: 20px 0;
            color: #ccc;
            font-style: italic;
        }
        .input-area {
            margin: 20px 0;
        }
        input {
            padding: 10px;
            font-size: 18px;
            width: 200px;
            border: none;
            border-radius: 5px;
            text-align: center;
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
        .feedback {
            margin: 20px 0;
            font-size: 18px;
            min-height: 27px;
        }
        .correct { color: #4CAF50; }
        .incorrect { color: #f44336; }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Kaleskes Word Scramble</h1>
        <p>Unscramble the words related to Kaleskes and Pangasinan cuisine!</p>
        
        <div class="score">Score: <span id="score">0</span></div>
        <div class="feedback" id="feedback"></div>
        
        <div class="scrambled-word" id="scrambledWord"></div>
        <div class="hint" id="hint"></div>
        
        <div class="input-area">
            <input type="text" id="answerInput" placeholder="Your answer">
            <button class="btn" onclick="checkAnswer()">Submit</button>
        </div>
        
        <button class="btn" onclick="nextWord()" id="nextBtn" style="display:none;">Next Word</button>
        <button class="btn" onclick="resetGame()">Reset</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const words = [
            { word: "KALESKES", hint: "Spicy beef offal soup from Dagupan" },
            { word: "BEEF", hint: "Main protein in Kaleskes" },
            { word: "SPICY", hint: "Characteristic taste of Kaleskes" },
            { word: "SOUP", hint: "Type of dish that Kaleskes is" },
            { word: "DAGUPAN", hint: "City where Kaleskes is popular" },
            { word: "OFFAL", hint: "Organ meats used in Kaleskes" },
            { word: "PANGASINAN", hint: "Province where this dish originates" },
            { word: "PEPPER", hint: "Spice that gives heat to the dish" }
        ];
        
        let currentWordIndex = 0;
        let score = 0;
        let scrambled = "";
        
        function scrambleWord(word) {
            let array = word.split('');
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array.join('');
        }
        
        function loadWord() {
            if (currentWordIndex >= words.length) {
                showCompletion();
                return;
            }
            
            const currentWord = words[currentWordIndex];
            scrambled = scrambleWord(currentWord.word);
            
            document.getElementById('scrambledWord').textContent = scrambled;
            document.getElementById('hint').textContent = `Hint: ${currentWord.hint}`;
            document.getElementById('answerInput').value = '';
            document.getElementById('feedback').textContent = '';
            document.getElementById('nextBtn').style.display = 'none';
            document.getElementById('answerInput').focus();
        }
        
        function checkAnswer() {
            const input = document.getElementById('answerInput');
            const answer = input.value.trim().toUpperCase();
            const correctAnswer = words[currentWordIndex].word;
            const feedback = document.getElementById('feedback');
            
            if (answer === correctAnswer) {
                feedback.textContent = 'Correct!';
                feedback.className = 'feedback correct';
                score += 10;
                document.getElementById('score').textContent = score;
                document.getElementById('nextBtn').style.display = 'inline-block';
            } else {
                feedback.textContent = 'Incorrect. Try again!';
                feedback.className = 'feedback incorrect';
            }
        }
        
        function nextWord() {
            currentWordIndex++;
            loadWord();
        }
        
        function showCompletion() {
            document.getElementById('scrambledWord').textContent = 'Game Complete!';
            document.getElementById('hint').textContent = `Final Score: ${score}/${words.length * 10}`;
            document.getElementById('input-area').style.display = 'none';
            document.getElementById('nextBtn').style.display = 'none';
            
            const feedback = document.getElementById('feedback');
            feedback.textContent = `Congratulations! You've completed the Kaleskes word scramble!`;
            feedback.className = 'feedback correct';
        }
        
        function resetGame() {
            currentWordIndex = 0;
            score = 0;
            document.getElementById('score').textContent = score;
            document.getElementById('input-area').style.display = 'block';
            loadWord();
        }
        
        // Allow Enter key to submit answer
        document.getElementById('answerInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                checkAnswer();
            }
        });
        
        // Initialize game
        loadWord();
    </script>
</body>
</html>