<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .calculator {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 30px;
            max-width: 400px;
            width: 100%;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .display {
            background: #f0f0f0;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: right;
        }

        .display input {
            width: 100%;
            border: none;
            background: transparent;
            font-size: 32px;
            text-align: right;
            color: #333;
            outline: none;
        }

        .result-display {
            background: #667eea;
            color: #fff;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: right;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            font-size: 24px;
            font-weight: bold;
        }

        .buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        button {
            padding: 20px;
            font-size: 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        button:active {
            transform: translateY(0);
        }

        .btn-number {
            background: #f0f0f0;
            color: #333;
        }

        .btn-number:hover {
            background: #e0e0e0;
        }

        .btn-operator {
            background: #667eea;
            color: #fff;
        }

        .btn-operator:hover {
            background: #5568d3;
        }

        .btn-equals {
            background: #764ba2;
            color: #fff;
            grid-column: span 2;
        }

        .btn-equals:hover {
            background: #633d8a;
        }

        .btn-clear {
            background: #ff6b6b;
            color: #fff;
        }

        .btn-clear:hover {
            background: #ee5a5a;
        }

        .error-message {
            background: #ff6b6b;
            color: #fff;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        .form-container {
            display: none;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: #667eea;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: #667eea;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .mode-toggle {
            text-align: center;
            margin-bottom: 15px;
        }

        .mode-toggle button {
            padding: 10px 20px;
            font-size: 14px;
            background: #f0f0f0;
            color: #333;
        }

        .mode-toggle button.active {
            background: #667eea;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h1>🧮 Calculator</h1>

        @if($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="mode-toggle">
            <button type="button" id="modeGui" class="active" onclick="switchMode('gui')">Visual Mode</button>
            <button type="button" id="modeForm" onclick="switchMode('form')">Form Mode</button>
        </div>

        <!-- Visual Calculator Mode -->
        <div id="guiMode">
            <div class="display">
                <input type="text" id="display" readonly value="0">
            </div>

            @if(isset($result))
            <div class="result-display">
                Result: {{ $result }}
            </div>
            @endif

            <form method="POST" action="{{ route('calculator.calculate') }}" id="calcForm">
                @csrf
                <input type="hidden" name="num1" id="num1" value="0">
                <input type="hidden" name="num2" id="num2" value="">
                <input type="hidden" name="operation" id="operation" value="">

                <div class="buttons">
                    <button type="button" class="btn-clear" onclick="clearDisplay()">C</button>
                    <button type="button" class="btn-operator" onclick="setOperator('/')">÷</button>
                    <button type="button" class="btn-operator" onclick="setOperator('*')">×</button>
                    <button type="button" class="btn-operator" onclick="backspace()">⌫</button>

                    <button type="button" class="btn-number" onclick="appendNumber('7')">7</button>
                    <button type="button" class="btn-number" onclick="appendNumber('8')">8</button>
                    <button type="button" class="btn-number" onclick="appendNumber('9')">9</button>
                    <button type="button" class="btn-operator" onclick="setOperator('-')">−</button>

                    <button type="button" class="btn-number" onclick="appendNumber('4')">4</button>
                    <button type="button" class="btn-number" onclick="appendNumber('5')">5</button>
                    <button type="button" class="btn-number" onclick="appendNumber('6')">6</button>
                    <button type="button" class="btn-operator" onclick="setOperator('+')">+</button>

                    <button type="button" class="btn-number" onclick="appendNumber('1')">1</button>
                    <button type="button" class="btn-number" onclick="appendNumber('2')">2</button>
                    <button type="button" class="btn-number" onclick="appendNumber('3')">3</button>
                    <button type="button" class="btn-equals" onclick="calculateResult()">=</button>

                    <button type="button" class="btn-number" onclick="appendNumber('0')" style="grid-column: span 2;">0</button>
                    <button type="button" class="btn-number" onclick="appendDecimal()">.</button>
                </div>
            </form>
        </div>

        <!-- Form Mode -->
        <div id="formMode" class="form-container">
            <form method="POST" action="{{ route('calculator.calculate') }}">
                @csrf
                <div class="form-group">
                    <label for="formNum1">First Number</label>
                    <input type="number" step="any" name="num1" id="formNum1" value="{{ old('num1', $num1 ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="operation">Operation</label>
                    <select name="operation" id="operationSelect" required>
                        <option value="add" {{ old('operation', $operation ?? '') == 'add' ? 'selected' : '' }}>Addition (+)</option>
                        <option value="subtract" {{ old('operation', $operation ?? '') == 'subtract' ? 'selected' : '' }}>Subtraction (−)</option>
                        <option value="multiply" {{ old('operation', $operation ?? '') == 'multiply' ? 'selected' : '' }}>Multiplication (×)</option>
                        <option value="divide" {{ old('operation', $operation ?? '') == 'divide' ? 'selected' : '' }}>Division (÷)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="formNum2">Second Number</label>
                    <input type="number" step="any" name="num2" id="formNum2" value="{{ old('num2', $num2 ?? '') }}" required>
                </div>

                <button type="submit" class="btn-submit">Calculate</button>
            </form>

            @if(isset($result))
            <div class="result-display" style="margin-top: 20px;">
                Result: {{ $result }}
            </div>
            @endif
        </div>
    </div>

    <script>
        let currentDisplay = '0';
        let firstNumber = null;
        let operator = null;
        let waitingForSecond = false;

        function updateDisplay() {
            document.getElementById('display').value = currentDisplay;
        }

        function appendNumber(num) {
            if (waitingForSecond) {
                currentDisplay = num;
                waitingForSecond = false;
            } else {
                currentDisplay = currentDisplay === '0' ? num : currentDisplay + num;
            }
            updateDisplay();
        }

        function appendDecimal() {
            if (waitingForSecond) {
                currentDisplay = '0.';
                waitingForSecond = false;
            } else if (!currentDisplay.includes('.')) {
                currentDisplay += '.';
            }
            updateDisplay();
        }

        function clearDisplay() {
            currentDisplay = '0';
            firstNumber = null;
            operator = null;
            waitingForSecond = false;
            updateDisplay();
        }

        function backspace() {
            if (currentDisplay.length > 1) {
                currentDisplay = currentDisplay.slice(0, -1);
            } else {
                currentDisplay = '0';
            }
            updateDisplay();
        }

        function setOperator(op) {
            if (firstNumber === null) {
                firstNumber = parseFloat(currentDisplay);
            } else if (!waitingForSecond) {
                calculateResult();
            }
            operator = op;
            waitingForSecond = true;
        }

        function calculateResult() {
            if (operator === null || firstNumber === null) return;

            const secondNumber = parseFloat(currentDisplay);
            let result;

            switch (operator) {
                case '+':
                    result = firstNumber + secondNumber;
                    break;
                case '-':
                    result = firstNumber - secondNumber;
                    break;
                case '*':
                    result = firstNumber * secondNumber;
                    break;
                case '/':
                    if (secondNumber === 0) {
                        alert('Division by zero is not allowed!');
                        clearDisplay();
                        return;
                    }
                    result = firstNumber / secondNumber;
                    break;
            }

            // Map operator to form operation name
            const operationMap = {
                '+': 'add',
                '-': 'subtract',
                '*': 'multiply',
                '/': 'divide'
            };

            // Submit to server
            document.getElementById('num1').value = firstNumber;
            document.getElementById('num2').value = secondNumber;
            document.getElementById('operation').value = operationMap[operator];
            document.getElementById('calcForm').submit();
        }

        function switchMode(mode) {
            const guiMode = document.getElementById('guiMode');
            const formMode = document.getElementById('formMode');
            const modeGui = document.getElementById('modeGui');
            const modeForm = document.getElementById('modeForm');

            if (mode === 'gui') {
                guiMode.style.display = 'block';
                formMode.style.display = 'none';
                modeGui.classList.add('active');
                modeForm.classList.remove('active');
            } else {
                guiMode.style.display = 'none';
                formMode.style.display = 'block';
                modeGui.classList.remove('active');
                modeForm.classList.add('active');
            }
        }
    </script>
</body>
</html>
