<?php
// games/binungey.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Binungey Trivia Game</title>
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
        .trivia-card {
            background: #333;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .question {
            font-size: 20px;
            margin-bottom: 20px;
        }
        .options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .option {
            background: #444;
            padding: 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .option:hover {
            background: #555;
            transform: translateY(-2px);
        }
        .option.correct {
            background: #4CAF50;
        }
        .option.incorrect {
            background: #f44336;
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
        .progress {
            height: 10px;
            background: #333;
            border-radius: 5px;
            margin: 20px 0;
        }
        .progress-bar {
            height: 100%;
            background: #e50914;
            border-radius: 5px;
            width: 0%;
            transition: width 0.3s;
        }
        .lives {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .life {
            width: 30px;
            height: 30px;
            background: #e50914;
            border-radius: 50%;
        }
        .life.lost {
            background: #666;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Binungey Trivia Challenge</h1>
        <p>Test your knowledge about this unique bamboo-cooked rice delicacy!</p>
        
        <div class="score">Score: <span id="score">0</span></div>
        <div class="lives" id="lives">
            <div class="life"></div>
            <div class="life"></div>
            <div class="life"></div>
        </div>
        <div class="progress">
            <div class="progress-bar" id="progressBar"></div>
        </div>
        
        <div class="trivia-card" id="triviaCard">
            <div class="question" id="question"></div>
            <div class="options" id="options"></div>
        </div>
        
        <button class="btn" onclick="nextQuestion()" id="nextBtn" style="display:none;">Next Question</button>
        <button class="btn" onclick="resetGame()" id="resetBtn" style="display:none;">Play Again</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const questions = [
            {
                question: "What is Binungey?",
                options: [
                    "A type of fish dish",
                    "Sticky rice cooked in bamboo",
                    "A vegetable stew",
                    "A sweet dessert soup"
                ],
                correct: 1,
                fact: "Binungey is a traditional delicacy from Bolinao, Pangasinan made from glutinous rice cooked inside bamboo tubes."
            },
            {
                question: "Where in Pangasinan is Binungey particularly famous?",
                options: [
                    "Dagupan City",
                    "Bolinao",
                    "Lingayen",
                    "Alaminos"
                ],
                correct: 1,
                fact: "Binungey is especially famous in Bolinao, where it's a must-try local specialty."
            },
            {
                question: "What gives Binungey its distinctive flavor?",
                options: [
                    "Coconut milk",
                    "Bamboo",
                    "Banana leaves",
                    "All of the above"
                ],
                correct: 3,
                fact: "Binungey gets its unique flavor from cooking with coconut milk inside bamboo tubes wrapped in banana leaves."
            },
            {
                question: "How is Binungey traditionally cooked?",
                options: [
                    "Steamed",
                    "Grilled over charcoal",
                    "Boiled in water",
                    "Baked in an oven"
                ],
                correct: 1,
                fact: "Binungey is traditionally grilled over charcoal, which gives it a smoky flavor and helps cook the rice evenly inside the bamboo."
            },
            {
                question: "What is the main ingredient of Binungey?",
                options: [
                    "Regular rice",
                    "Glutinous rice",
                    "Corn grits",
                    "Tapioca pearls"
                ],
                correct: 1,
                fact: "The main ingredient of Binungey is glutinous (sticky) rice, which gives it its characteristic chewy texture."
            },
            {
                question: "How long does it typically take to cook Binungey?",
                options: [
                    "15-20 minutes",
                    "30-45 minutes",
                    "1-2 hours",
                    "3-4 hours"
                ],
                correct: 2,
                fact: "Binungey typically takes about 1-2 hours to cook properly, allowing the rice to absorb the coconut milk and develop its signature texture."
            },
            {
                question: "What is the traditional serving method for Binungey?",
                options: [
                    "Served in bowls",
                    "Eaten directly from the bamboo",
                    "Wrapped in paper",
                    "Served on banana leaves"
                ],
                correct: 1,
                fact: "Binungey is traditionally eaten directly from the bamboo tube, which adds to the unique dining experience."
            },
            {
                question: "When is Binungey commonly served?",
                options: [
                    "Only during festivals",
                    "As a regular breakfast food",
                    "As a dessert or snack",
                    "As a main course"
                ],
                correct: 2,
                fact: "Binungey is commonly served as a dessert or snack, enjoyed for its sweet and creamy flavor."
            }
        ];
        
        let currentQuestion = 0;
        let score = 0;
        let lives = 3;
        let answered = false;
        
        function loadQuestion() {
            if (currentQuestion >= questions.length) {
                showResults();
                return;
            }
            
            const q = questions[currentQuestion];
            document.getElementById('question').textContent = q.question;
            
            const optionsContainer = document.getElementById('options');
            optionsContainer.innerHTML = q.options.map((option, index) => 
                `<div class="option" onclick="selectOption(${index})">${option}</div>`
            ).join('');
            
            document.getElementById('nextBtn').style.display = 'none';
            updateProgress();
            answered = false;
        }
        
        function selectOption(selectedIndex) {
            if (answered) return;
            
            answered = true;
            const options = document.querySelectorAll('.option');
            const correctIndex = questions[currentQuestion].correct;
            const fact = questions[currentQuestion].fact;
            
            options.forEach((option, index) => {
                if (index === correctIndex) {
                    option.classList.add('correct');
                } else if (index === selectedIndex && index !== correctIndex) {
                    option.classList.add('incorrect');
                }
            });
            
            if (selectedIndex === correctIndex) {
                score += 10;
                document.getElementById('score').textContent = score;
            } else {
                lives--;
                updateLives();
            }
            
            // Show fact
            document.getElementById('question').textContent = fact;
            
            document.getElementById('nextBtn').style.display = 'inline-block';
            
            if (lives <= 0) {
                setTimeout(showResults, 1500);
            }
        }
        
        function updateProgress() {
            const progress = (currentQuestion / questions.length) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;
        }
        
        function updateLives() {
            const lifeElements = document.querySelectorAll('.life');
            lifeElements.forEach((life, index) => {
                if (index < lives) {
                    life.classList.remove('lost');
                } else {
                    life.classList.add('lost');
                }
            });
        }
        
        function nextQuestion() {
            currentQuestion++;
            loadQuestion();
        }
        
        function showResults() {
            const card = document.getElementById('triviaCard');
            card.innerHTML = `
                <h2>Game Over!</h2>
                <p>Your final score: ${score}</p>
                <p>${score >= 60 ? 'Excellent! You really know your Binungey!' : 
                    score >= 30 ? 'Good job! You know quite a bit about Binungey!' : 
                    'Keep learning about this unique Pangasinan delicacy!'}</p>
            `;
            document.getElementById('nextBtn').style.display = 'none';
            document.getElementById('resetBtn').style.display = 'inline-block';
        }
        
        function resetGame() {
            currentQuestion = 0;
            score = 0;
            lives = 3;
            document.getElementById('score').textContent = score;
            document.getElementById('resetBtn').style.display = 'none';
            updateLives();
            loadQuestion();
        }
        
        // Initialize game
        loadQuestion();
    </script>
</body>
</html>