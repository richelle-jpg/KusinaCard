<?php
// games/longganisa.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Longganisa Alaminos Sorting Game</title>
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
        .sorting-area {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
        }
        .ingredients, .process-steps {
            width: 45%;
            background: #333;
            padding: 15px;
            border-radius: 10px;
            min-height: 300px;
        }
        .ingredient, .step {
            background: #444;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            cursor: grab;
        }
        .step {
            background: #555;
            min-height: 50px;
        }
        .step.occupied {
            background: #666;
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
        .correct { color: #4CAF50; }
        .incorrect { color: #f44336; }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Longganisa Alaminos Sorting Game</h1>
        <p>Arrange the steps in the correct order to make authentic Longganisa Alaminos!</p>
        
        <div class="score">Score: <span id="score">0</span></div>
        <div class="feedback" id="feedback"></div>
        <div class="instructions">Drag the ingredients to the correct preparation steps</div>
        
        <div class="sorting-area">
            <div class="ingredients" id="ingredients">
                <div class="ingredient" draggable="true" data-step="1">Ground Pork</div>
                <div class="ingredient" draggable="true" data-step="2">Garlic</div>
                <div class="ingredient" draggable="true" data-step="3">Vinegar</div>
                <div class="ingredient" draggable="true" data-step="4">Salt & Pepper</div>
                <div class="ingredient" draggable="true" data-step="5">Achuete (for color)</div>
                <div class="ingredient" draggable="true" data-step="6">Curing</div>
                <div class="ingredient" draggable="true" data-step="7">Stuffing</div>
                <div class="ingredient" draggable="true" data-step="8">Toothpick tying</div>
            </div>
            
            <div class="process-steps" id="processSteps">
                <div class="step" data-step="1">Step 1: Prepare main protein</div>
                <div class="step" data-step="2">Step 2: Add flavor base</div>
                <div class="step" data-step="3">Step 3: Add souring agent</div>
                <div class="step" data-step="4">Step 4: Season with spices</div>
                <div class="step" data-step="5">Step 5: Add distinctive color</div>
                <div class="step" data-step="6">Step 6: Allow to cure/marinate</div>
                <div class="step" data-step="7">Step 7: Stuff into casings</div>
                <div class="step" data-step="8">Step 8: Final preparation</div>
            </div>
        </div>
        
        <button class="btn" onclick="checkOrder()">Check Order</button>
        <button class="btn" onclick="resetGame()">Reset</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        let score = 0;
        let attempts = 0;
        
        // Set up drag and drop
        const ingredients = document.querySelectorAll('.ingredient');
        const steps = document.querySelectorAll('.step');
        
        ingredients.forEach(ingredient => {
            ingredient.addEventListener('dragstart', dragStart);
        });
        
        steps.forEach(step => {
            step.addEventListener('dragover', dragOver);
            step.addEventListener('drop', dropIngredient);
        });
        
        function dragStart(e) {
            e.dataTransfer.setData('text/plain', e.target.dataset.step);
            e.dataTransfer.setData('text/html', e.target.outerHTML);
        }
        
        function dragOver(e) {
            e.preventDefault();
        }
        
        function dropIngredient(e) {
            e.preventDefault();
            const stepNumber = e.dataTransfer.getData('text/plain');
            const ingredientHTML = e.dataTransfer.getData('text/html');
            
            // Check if this step already has an ingredient
            if (e.target.classList.contains('step') && !e.target.classList.contains('occupied')) {
                // Check if the ingredient matches the step
                if (e.target.dataset.step === stepNumber) {
                    e.target.innerHTML = ingredientHTML;
                    e.target.classList.add('occupied');
                    e.target.classList.add('correct');
                    
                    // Make it no longer draggable
                    e.target.setAttribute('draggable', 'false');
                    e.target.style.cursor = 'default';
                    
                    score += 5;
                    document.getElementById('score').textContent = score;
                    
                    // Check if all steps are filled
                    checkCompletion();
                } else {
                    // Wrong placement
                    const feedback = document.getElementById('feedback');
                    feedback.textContent = 'That ingredient doesn\'t belong here! Try again.';
                    feedback.className = 'feedback incorrect';
                    
                    setTimeout(() => {
                        feedback.textContent = '';
                    }, 2000);
                }
            }
        }
        
        function checkCompletion() {
            const occupiedSteps = document.querySelectorAll('.step.occupied');
            if (occupiedSteps.length === steps.length) {
                setTimeout(() => {
                    document.getElementById('feedback').textContent = 'Congratulations! You\'ve correctly prepared Longganisa Alaminos!';
                    document.getElementById('feedback').className = 'feedback correct';
                }, 500);
            }
        }
        
        function checkOrder() {
            const occupiedSteps = document.querySelectorAll('.step.occupied');
            let correct = true;
            
            occupiedSteps.forEach(step => {
                if (!step.classList.contains('correct')) {
                    correct = false;
                }
            });
            
            const feedback = document.getElementById('feedback');
            if (correct && occupiedSteps.length === steps.length) {
                feedback.textContent = 'Perfect! Your Longganisa Alaminos preparation is correct!';
                feedback.className = 'feedback correct';
                score += 20;
                document.getElementById('score').textContent = score;
            } else {
                feedback.textContent = 'Some steps are incorrect or missing. Keep trying!';
                feedback.className = 'feedback incorrect';
            }
        }
        
        function resetGame() {
            // Reset ingredients
            const ingredientsContainer = document.getElementById('ingredients');
            ingredientsContainer.innerHTML = `
                <div class="ingredient" draggable="true" data-step="1">Ground Pork</div>
                <div class="ingredient" draggable="true" data-step="2">Garlic</div>
                <div class="ingredient" draggable="true" data-step="3">Vinegar</div>
                <div class="ingredient" draggable="true" data-step="4">Salt & Pepper</div>
                <div class="ingredient" draggable="true" data-step="5">Achuete (for color)</div>
                <div class="ingredient" draggable="true" data-step="6">Curing</div>
                <div class="ingredient" draggable="true" data-step="7">Stuffing</div>
                <div class="ingredient" draggable="true" data-step="8">Toothpick tying</div>
            `;
            
            // Reset steps
            const stepsContainer = document.getElementById('processSteps');
            stepsContainer.innerHTML = `
                <div class="step" data-step="1">Step 1: Prepare main protein</div>
                <div class="step" data-step="2">Step 2: Add flavor base</div>
                <div class="step" data-step="3">Step 3: Add souring agent</div>
                <div class="step" data-step="4">Step 4: Season with spices</div>
                <div class="step" data-step="5">Step 5: Add distinctive color</div>
                <div class="step" data-step="6">Step 6: Allow to cure/marinate</div>
                <div class="step" data-step="7">Step 7: Stuff into casings</div>
                <div class="step" data-step="8">Step 8: Final preparation</div>
            `;
            
            // Reset score and feedback
            score = 0;
            attempts = 0;
            document.getElementById('score').textContent = score;
            document.getElementById('feedback').textContent = '';
            
            // Reattach event listeners
            const newIngredients = document.querySelectorAll('.ingredient');
            const newSteps = document.querySelectorAll('.step');
            
            newIngredients.forEach(ingredient => {
                ingredient.addEventListener('dragstart', dragStart);
            });
            
            newSteps.forEach(step => {
                step.addEventListener('dragover', dragOver);
                step.addEventListener('drop', dropIngredient);
            });
        }
    </script>
</body>
</html>