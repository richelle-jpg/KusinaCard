<?php
// games/pansit-cabagan.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pansit Cabagan Cooking Game</title>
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
        .kitchen {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }
        .ingredient {
            width: 80px;
            height: 80px;
            background: #333;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            cursor: grab;
        }
        .ingredient-name {
            font-size: 12px;
            margin-top: 5px;
        }
        .cooking-area {
            width: 300px;
            height: 200px;
            background: #444;
            border: 2px dashed #666;
            border-radius: 10px;
            margin: 20px auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 10px;
        }
        .step {
            margin: 10px 0;
            padding: 10px;
            background: #333;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .step.completed {
            background: #4CAF50;
        }
        .step-number {
            background: #e50914;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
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
        .timer {
            font-size: 24px;
            margin: 20px 0;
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
    <div class="game-container">
        <h1>Pansit Cabagan Cooking Game</h1>
        <p>Follow the steps to cook authentic Pansit Cabagan!</p>
        
        <div class="score">Score: <span id="score">0</span></div>
        <div class="timer">Time: <span id="timer">0</span>s</div>
        <div class="feedback" id="feedback"></div>
        
        <div class="progress">
            <div class="progress-bar" id="progressBar"></div>
        </div>
        
        <div class="steps" id="stepsContainer"></div>
        
        <div class="kitchen" id="kitchen"></div>
        
        <div class="cooking-area" id="cookingArea">
            Drop ingredients here in the correct order
        </div>
        
        <button class="btn" id="startBtn" onclick="startCooking()">Start Cooking</button>
        <button class="btn" id="serveBtn" onclick="serveDish()" disabled>Serve Dish</button>
        <button class="btn" onclick="resetGame()">Reset</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        const recipe = [
            { step: "Heat oil in pan", ingredient: "oil", emoji: "🛢️" },
            { step: "Sauté garlic and onion", ingredient: "garlic-onion", emoji: "🧄🧅" },
            { step: "Add pork and cook until brown", ingredient: "pork", emoji: "🐖" },
            { step: "Add vegetables", ingredient: "vegetables", emoji: "🥕🥬" },
            { step: "Add noodles", ingredient: "noodles", emoji: "🍜" },
            { step: "Add seasoning and sauce", ingredient: "seasoning", emoji: "🧂🍶" },
            { step: "Add eggs", ingredient: "eggs", emoji: "🥚" },
            { step: "Mix well and serve", ingredient: "serve", emoji: "🍽️" }
        ];
        
        let currentStep = 0;
        let timer = 0;
        let timerInterval;
        let cookingStarted = false;
        let score = 0;
        let ingredientsAdded = [];
        
        function initGame() {
            // Create steps
            const stepsContainer = document.getElementById('stepsContainer');
            stepsContainer.innerHTML = '';
            
            recipe.forEach((step, index) => {
                const stepElement = document.createElement('div');
                stepElement.className = 'step';
                stepElement.id = `step${index}`;
                stepElement.innerHTML = `
                    <div class="step-number">${index + 1}</div>
                    <div>${step.step}</div>
                    <div>${step.emoji}</div>
                `;
                stepsContainer.appendChild(stepElement);
            });
            
            // Create ingredients
            const kitchen = document.getElementById('kitchen');
            kitchen.innerHTML = '';
            
            recipe.forEach(step => {
                if (step.ingredient !== "serve") {
                    const ingredient = document.createElement('div');
                    ingredient.className = 'ingredient';
                    ingredient.draggable = true;
                    ingredient.dataset.ingredient = step.ingredient;
                    ingredient.innerHTML = `
                        <div>${step.emoji}</div>
                        <div class="ingredient-name">${step.ingredient}</div>
                    `;
                    ingredient.addEventListener('dragstart', dragStart);
                    kitchen.appendChild(ingredient);
                }
            });
            
            updateProgress();
        }
        
        function startTimer() {
            timer = 0;
            clearInterval(timerInterval);
            timerInterval = setInterval(() => {
                timer++;
                document.getElementById('timer').textContent = timer;
            }, 1000);
        }
        
        function startCooking() {
            if (!cookingStarted) {
                cookingStarted = true;
                startTimer();
                document.getElementById('startBtn').disabled = true;
                setupDragAndDrop();
            }
        }
        
        function setupDragAndDrop() {
            const cookingArea = document.getElementById('cookingArea');
            
            cookingArea.addEventListener('dragover', dragOver);
            cookingArea.addEventListener('drop', dropIngredient);
        }
        
        function dragStart(e) {
            e.dataTransfer.setData('text/plain', e.target.dataset.ingredient);
        }
        
        function dragOver(e) {
            e.preventDefault();
        }
        
        function dropIngredient(e) {
            e.preventDefault();
            if (!cookingStarted || currentStep >= recipe.length) return;
            
            const ingredient = e.dataTransfer.getData('text/plain');
            const cookingArea = document.getElementById('cookingArea');
            
            if (ingredient === recipe[currentStep].ingredient) {
                // Correct ingredient
                const ingredientElement = document.createElement('div');
                ingredientElement.className = 'ingredient';
                ingredientElement.innerHTML = recipe[currentStep].emoji;
                cookingArea.appendChild(ingredientElement);
                
                // Mark step as completed
                document.getElementById(`step${currentStep}`).classList.add('completed');
                ingredientsAdded.push(ingredient);
                currentStep++;
                
                // Update score
                score += 10;
                document.getElementById('score').textContent = score;
                
                updateProgress();
                
                // Check if all steps are completed
                if (currentStep === recipe.length) {
                    document.getElementById('serveBtn').disabled = false;
                    document.getElementById('feedback').textContent = 'All ingredients added! Ready to serve.';
                    document.getElementById('feedback').style.color = '#4CAF50';
                } else {
                    document.getElementById('feedback').textContent = 'Correct! Next step: ' + recipe[currentStep].step;
                    document.getElementById('feedback').style.color = '#4CAF50';
                    
                    setTimeout(() => {
                        document.getElementById('feedback').textContent = '';
                    }, 2000);
                }
            } else {
                // Wrong ingredient
                document.getElementById('feedback').textContent = 'Wrong ingredient! Check the recipe steps.';
                document.getElementById('feedback').style.color = '#f44336';
                cookingArea.style.borderColor = '#e50914';
                
                setTimeout(() => {
                    document.getElementById('feedback').textContent = '';
                    cookingArea.style.borderColor = '#666';
                }, 2000);
            }
        }
        
        function updateProgress() {
            const progress = (currentStep / recipe.length) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;
        }
        
        function serveDish() {
            clearInterval(timerInterval);
            
            // Calculate final score
            const timeBonus = Math.max(0, 300 - timer); // Bonus for faster completion
            const perfectBonus = ingredientsAdded.length === recipe.length - 1 ? 50 : 0; // -1 because "serve" isn't an ingredient
            
            score += timeBonus + perfectBonus;
            document.getElementById('score').textContent = score;
            
            // Show completion message
            let message = 'Dish served! ';
            if (perfectBonus > 0) {
                message += `Perfect cooking! +${perfectBonus} bonus. `;
            }
            message += `Time bonus: +${timeBonus}. Final score: ${score}`;
            
            document.getElementById('feedback').textContent = message;
            document.getElementById('feedback').style.color = '#4CAF50';
            
            // Show completed dish
            const cookingArea = document.getElementById('cookingArea');
            cookingArea.innerHTML = '';
            const completedDish = document.createElement('div');
            completedDish.style.fontSize = '80px';
            completedDish.textContent = '🍜';
            cookingArea.appendChild(completedDish);
            
            document.getElementById('serveBtn').disabled = true;
        }
        
        function resetGame() {
            currentStep = 0;
            cookingStarted = false;
            timer = 0;
            score = 0;
            ingredientsAdded = [];
            document.getElementById('score').textContent = score;
            document.getElementById('timer').textContent = timer;
            document.getElementById('feedback').textContent = '';
            document.getElementById('startBtn').disabled = false;
            document.getElementById('serveBtn').disabled = true;
            document.getElementById('cookingArea').innerHTML = 'Drop ingredients here in the correct order';
            document.getElementById('cookingArea').style.borderColor = '#666';
            clearInterval(timerInterval);
            initGame();
        }
        
        // Initialize game
        initGame();
    </script>
</body>
</html>