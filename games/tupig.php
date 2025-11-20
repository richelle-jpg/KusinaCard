<?php
// games/tupig.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tupig Cooking Game</title>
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
            align-items: center;
            justify-content: center;
            font-size: 30px;
            cursor: grab;
        }
        .cooking-area {
            width: 200px;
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
        }
        .step {
            margin: 10px 0;
            padding: 10px;
            background: #333;
            border-radius: 5px;
        }
        .step.completed {
            background: #4CAF50;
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
        .timer {
            font-size: 24px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1>Tupig Cooking Game</h1>
        <p>Follow the steps to make delicious Tupig!</p>
        
        <div class="timer">Time: <span id="timer">0</span>s</div>
        
        <div class="steps">
            <div class="step" id="step1">1. Prepare glutinous rice</div>
            <div class="step" id="step2">2. Add coconut milk</div>
            <div class="step" id="step3">3. Mix with sugar</div>
            <div class="step" id="step4">4. Wrap in banana leaves</div>
            <div class="step" id="step5">5. Grill until cooked</div>
        </div>
        
        <div class="kitchen">
            <div class="ingredient" draggable="true" data-ingredient="rice">🍚</div>
            <div class="ingredient" draggable="true" data-ingredient="coconut">🥥</div>
            <div class="ingredient" draggable="true" data-ingredient="sugar">🍬</div>
            <div class="ingredient" draggable="true" data-ingredient="leaves">🍃</div>
        </div>
        
        <div class="cooking-area" id="cookingArea">
            Drop ingredients here
        </div>
        
        <button class="btn" onclick="startCooking()" id="cookBtn">Start Cooking</button>
        <button class="btn" onclick="resetGame()">Reset</button>
        <button class="btn" onclick="window.close()">Close</button>
    </div>

    <script>
        let currentStep = 0;
        let timer = 0;
        let timerInterval;
        let cookingStarted = false;
        const steps = ['rice', 'coconut', 'sugar', 'leaves', 'cook'];
        const stepElements = [
            document.getElementById('step1'),
            document.getElementById('step2'),
            document.getElementById('step3'),
            document.getElementById('step4'),
            document.getElementById('step5')
        ];
        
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
                document.getElementById('cookBtn').disabled = true;
                setupDragAndDrop();
            }
        }
        
        function setupDragAndDrop() {
            const ingredients = document.querySelectorAll('.ingredient');
            const cookingArea = document.getElementById('cookingArea');
            
            ingredients.forEach(ingredient => {
                ingredient.addEventListener('dragstart', dragStart);
            });
            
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
            if (!cookingStarted || currentStep >= steps.length) return;
            
            const ingredient = e.dataTransfer.getData('text/plain');
            const cookingArea = document.getElementById('cookingArea');
            
            if (ingredient === steps[currentStep]) {
                // Correct ingredient
                const ingredientElement = document.createElement('div');
                ingredientElement.className = 'ingredient';
                ingredientElement.innerHTML = getIngredientEmoji(ingredient);
                cookingArea.appendChild(ingredientElement);
                
                // Mark step as completed
                stepElements[currentStep].classList.add('completed');
                currentStep++;
                
                // Check if all steps are completed
                if (currentStep === steps.length - 1) {
                    setTimeout(() => {
                        stepElements[currentStep].classList.add('completed');
                        clearInterval(timerInterval);
                        setTimeout(() => {
                            alert(`Congratulations! You made delicious Tupig in ${timer} seconds!`);
                        }, 500);
                    }, 1000);
                }
            } else {
                // Wrong ingredient
                cookingArea.style.borderColor = '#e50914';
                setTimeout(() => {
                    cookingArea.style.borderColor = '#666';
                }, 500);
            }
        }
        
        function getIngredientEmoji(ingredient) {
            const emojis = {
                'rice': '🍚',
                'coconut': '🥥',
                'sugar': '🍬',
                'leaves': '🍃',
                'cook': '🔥'
            };
            return emojis[ingredient] || '❓';
        }
        
        function resetGame() {
            currentStep = 0;
            cookingStarted = false;
            clearInterval(timerInterval);
            document.getElementById('timer').textContent = '0';
            document.getElementById('cookBtn').disabled = false;
            
            stepElements.forEach(step => {
                step.classList.remove('completed');
            });
            
            document.getElementById('cookingArea').innerHTML = 'Drop ingredients here';
        }
    </script>
</body>
</html>