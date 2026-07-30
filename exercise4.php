<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Exercise 4 - Loops & Functions</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7f6;
            color: #333;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            max-width: 800px;
            width: 100%;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-left: 5px solid #3498db;
        }

        .card h2 {
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .output {
            background-color: #282c34;
            color: #abb2bf;
            padding: 12px 16px;
            border-radius: 6px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.95rem;
            line-height: 1.5;
            white-space: pre-line;
        }

        .observation {
            margin-top: 10px;
            font-size: 0.85rem;
            color: #7f8c8d;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>PHP Exercise 4</h1>

    <!-- Exercise 1 -->
    <div class="card">
        <h2>For Loop (0 to 10)</h2>
        <div class="output"><?php
            for ($i = 0; $i <= 10; $i++) {
                echo "i is equal to $i\n";
            }
        ?></div>
    </div>

    <!-- Exercise 2 -->
    <div class="card">
        <h2>Car Array (For Loop)</h2>
        <div class="output"><?php
            $cars = ['Jaguar F-Type', 'Supra', 'Porsche 911'];
            for ($i = 0; $i < count($cars); $i++) {
                echo $cars[$i] . "\n";
            }
        ?></div>
    </div>

    <!-- Exercise 3 -->
    <div class="card">
        <h2>Car Array (Foreach Loop)</h2>
        <div class="output"><?php
            foreach ($cars as $car) {
                echo $car . "\n";
            }
        ?></div>
    </div>

    <!-- Exercise 4 -->
    <div class="card">
        <h2>While Loop (0 to 5)</h2>
        <div class="output"><?php
            $y = 0;
            while ($y <= 5) {
                echo "X is equal to: $y\n";
                $y++;
            }
        ?></div>
    </div>

    <!-- Exercise 5 -->
    <div class="card">
        <h2>Do-While Loop</h2>
        <div class="output"><?php
            $Y = 6;
            do {
                echo "Y is equal to: $Y\n";
                $Y++;
            } while ($Y <= 5);
        ?></div>
        <p class="observation">Note: Executes once even though Y (6) is greater than 5 because do-while evaluates the condition after running.</p>
    </div>

    <!-- Exercise 6 -->
    <div class="card">
        <h2>Function: printMyName</h2>
        <div class="output"><?php
            function printMyName($name) {
                echo "Hello, $name\n";
            }
            printMyName('Jack');
        ?></div>
    </div>

    <!-- Exercise 7 -->
    <div class="card">
        <h2>Function: multiply</h2>
        <div class="output"><?php
            function multiply($num1, $num2) {
                return $num1 * $num2;
            }
            $result = multiply(5, 2);
            echo "Result of 5 * 2 = $result\n";
        ?></div>
    </div>

    <!-- Exercise 8 -->
    <div class="card">
        <h2>Function: arrayLooper</h2>
        <div class="output"><?php
            function arrayLooper($array) {
                foreach ($array as $element) {
                    echo $element . "\n";
                }
            }
            $fruits = ['Apple', 'Orange', 'Mango', 'Banana'];
            arrayLooper($fruits);
        ?></div>
    </div>

</div>

</body>
</html>