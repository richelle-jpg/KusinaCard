<?php
// games/puto.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Putong Calasiao Counting Game</title>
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
        .puto-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin: 30px 0;
            min-height: 200px;
        }
        .puto {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            font-weight: bold;
        }
        .question {
            font-size: 24px;
            margin: 20px 0;
        }
        .input-area {
            margin: 20px 0;
        }
        input {
            padding: 10px;
            font-size: 18px;
            width: 100px;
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
        .level {
            font-size: 18px;
            margin: 10px 0;
        }
        .feedback {
            margin: 20px 0;
            font-size: 18px;
            min-height: 27px;
        }
        .correct { color: #4CAF50; }
        .incorrect { color: #f44336; }
        .timer {
            font-size: 18px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Putong Calasiao Counting Game</h1>
        <p>Count the Putong Calasiao rice cakes as quickly as you can!</p>
        
        <div class="level">Level: <span id="level">1</span>/5</div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="timer">Time: <span id="timer">0</span>s</div>
        <div class="feedback" id="feedback"></div>
        
        <div class="question" id="question"></div>
        <div class="puto-container" id="putoContainer"></div>
        
        <div class="input-area">
            <input type="number" id="answerInput" placeholder="Your answer">
            <button class="btn" onclick="checkAnswer()">Submit</button>
        </div>
        
        <button class="btn" onclick="nextQuestion()" id="nextBtn" style="display:none;">Next Question</button>
        <button class="btn" onclick="resetGame()">Reset</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const levels = [
            { min: 5, max: 10, time: 10 },   // Level 1
            { min: 10, max: 20, time: 8 },   // Level 2
            { min: 15, max: 30, time: 7 },   // Level 3
            { min: 20, max: 40, time: 6 },   // Level 4
            { min: 25, max: 50, time: 5 }    // Level 5
        ];
        
        let currentLevel = 0;
        let score = 0;
        let currentAnswer = 0;
        let timer = 0;
        let timerInterval;
        let questionActive = false;
        
        function generateQuestion() {
            if (currentLevel >= levels.length) {
                showCompletion();
                return;
            }
            
            const level = levels[currentLevel];
            currentAnswer = Math.floor(Math.random() * (level.max - level.min + 1)) + level.min;
            
            document.getElementById('question').textContent = `How many Putong Calasiao rice cakes do you see?`;
            document.getElementById('level').textContent = currentLevel + 1;
            document.getElementById('answerInput').value = '';
            document.getElementById('feedback').textContent = '';
            document.getElementById('nextBtn').style.display = 'none';
            document.getElementById('answerInput').focus();
            
            // Generate puto elements
            const container = document.getElementById('putoContainer');
            container.innerHTML = '';
            
            for (let i = 0; i < currentAnswer; i++) {
                const puto = document.createElement('div');
                puto.className = 'puto';
                puto.textContent = '🍚';
                container.appendChild(puto);
            }
            
            // Start timer for this question
            startQuestionTimer();
            questionActive = true;
        }
        
        function startQuestionTimer() {
            timer = levels[currentLevel].time;
            document.getElementById('timer').textContent = timer;
            
            clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timer--;
                document.getElementById('timer').textContent = timer;
                
                if (timer <= 0) {
                    clearInterval(timerInterval);
                    timeUp();
                }
            }, 1000);
        }
        
        function checkAnswer() {
            if (!questionActive) return;
            
            clearInterval(timerInterval);
            questionActive = false;
            
            const input = document.getElementById('answerInput');
            const answer = parseInt(input.value);
            const feedback = document.getElementById('feedback');
            
            if (isNaN(answer)) {
                feedback.textContent = 'Please enter a number!';
                feedback.className = 'feedback incorrect';
                return;
            }
            
            if (answer === currentAnswer) {
                feedback.textContent = 'Correct!';
                feedback.className = 'feedback correct';
                
                // Calculate points based on time left
                const timeBonus = Math.floor(timer * 2);
                const levelBonus = (currentLevel + 1) * 5;
                const points = 10 + timeBonus + levelBonus;
                
                score += points;
                document.getElementById('score').textContent = score;
                
                feedback.textContent += ` +${points} points (10 base + ${timeBonus} time bonus + ${levelBonus} level bonus)`;
            } else {
                feedback.textContent = `Incorrect. The answer was ${currentAnswer}.`;
                feedback.className = 'feedback incorrect';
            }
            
            document.getElementById('nextBtn').style.display = 'inline-block';
        }
        
        function timeUp() {
            if (!questionActive) return;
            
            questionActive = false;
            const feedback = document.getElementById('feedback');
            feedback.textContent = `Time's up! The answer was ${currentAnswer}.`;
            feedback.className = 'feedback incorrect';
            document.getElementById('nextBtn').style.display = 'inline-block';
        }
        
        function nextQuestion() {
            currentLevel++;
            generateQuestion();
        }
        
        function showCompletion() {
            document.getElementById('question').textContent = 'Game Complete!';
            document.getElementById('putoContainer').innerHTML = '';
            document.getElementById('input-area').style.display = 'none';
            document.getElementById('nextBtn').style.display = 'none';
            
            const feedback = document.getElementById('feedback');
            feedback.textContent = `Congratulations! Your final score: ${score}`;
            feedback.className = 'feedback correct';
        }
        
        function resetGame() {
            currentLevel = 0;
            score = 0;
            document.getElementById('score').textContent = score;
            document.getElementById('input-area').style.display = 'block';
            document.getElementById('nextBtn').style.display = 'none';
            generateQuestion();
        }
        
        // Allow Enter key to submit answer
        document.getElementById('answerInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                checkAnswer();
            }
        });
        
        // Initialize game
        generateQuestion();
    </script>
</body>
</html>