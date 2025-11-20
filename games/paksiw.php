<?php
// games/paksiw.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Paksiw na Bangus Quiz</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #1a1a1a;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .quiz-container {
            max-width: 600px;
            margin: 0 auto;
            background: #2a2a2a;
            padding: 20px;
            border-radius: 10px;
        }
        .question {
            margin: 20px 0;
            font-size: 18px;
        }
        .options {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 20px 0;
        }
        .option {
            background: #333;
            padding: 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .option:hover {
            background: #444;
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
    </style>
</head>
<body>
    <div class="quiz-container">
        <h1>Paksiw na Bangus Quiz</h1>
        <p>Test your knowledge about this classic Pangasinan dish!</p>
        
        <div class="score">Score: <span id="score">0</span>/5</div>
        <div class="progress">
            <div class="progress-bar" id="progressBar"></div>
        </div>
        
        <div id="questionContainer"></div>
        
        <button class="btn" onclick="resetQuiz()" id="resetBtn" style="display:none;">Try Again</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const questions = [
            {
                question: "What is the main ingredient in Paksiw na Bangus?",
                options: ["Chicken", "Bangus (Milkfish)", "Pork", "Beef"],
                correct: 1
            },
            {
                question: "What gives Paksiw its distinctive sour taste?",
                options: ["Lemon", "Vinegar", "Calamansi", "Tamarind"],
                correct: 1
            },
            {
                question: "Which vegetable is commonly added to Paksiw na Bangus?",
                options: ["Potato", "Eggplant", "Cabbage", "Carrot"],
                correct: 1
            },
            {
                question: "Paksiw na Bangus is a specialty of which Pangasinan town?",
                options: ["Dagupan", "Lingayen", "Alaminos", "Urdaneta"],
                correct: 1
            },
            {
                question: "How is Paksiw na Bangus typically cooked?",
                options: ["Fried", "Grilled", "Simmered", "Baked"],
                correct: 2
            }
        ];
        
        let currentQuestion = 0;
        let score = 0;
        let answered = false;
        
        function loadQuestion() {
            if (currentQuestion >= questions.length) {
                showResults();
                return;
            }
            
            const q = questions[currentQuestion];
            const container = document.getElementById('questionContainer');
            
            container.innerHTML = `
                <div class="question">${q.question}</div>
                <div class="options">
                    ${q.options.map((option, index) => 
                        `<div class="option" onclick="selectOption(${index})">${option}</div>`
                    ).join('')}
                </div>
            `;
            
            updateProgress();
            answered = false;
        }
        
        function selectOption(selectedIndex) {
            if (answered) return;
            
            answered = true;
            const options = document.querySelectorAll('.option');
            const correctIndex = questions[currentQuestion].correct;
            
            options.forEach((option, index) => {
                if (index === correctIndex) {
                    option.classList.add('correct');
                } else if (index === selectedIndex && index !== correctIndex) {
                    option.classList.add('incorrect');
                }
            });
            
            if (selectedIndex === correctIndex) {
                score++;
                document.getElementById('score').textContent = score;
            }
            
            setTimeout(() => {
                currentQuestion++;
                loadQuestion();
            }, 1500);
        }
        
        function updateProgress() {
            const progress = (currentQuestion / questions.length) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;
        }
        
        function showResults() {
            const container = document.getElementById('questionContainer');
            container.innerHTML = `
                <h2>Quiz Complete!</h2>
                <p>Your final score: ${score}/${questions.length}</p>
                <p>${score === questions.length ? 'Perfect! You know your Paksiw!' : 
                    score >= 3 ? 'Good job! You know quite a bit about Paksiw!' : 
                    'Keep learning about Pangasinan cuisine!'}</p>
            `;
            document.getElementById('resetBtn').style.display = 'inline-block';
        }
        
        function resetQuiz() {
            currentQuestion = 0;
            score = 0;
            document.getElementById('score').textContent = score;
            document.getElementById('resetBtn').style.display = 'none';
            loadQuestion();
        }
        
        // Initialize quiz
        loadQuestion();
    </script>
</body>
</html>