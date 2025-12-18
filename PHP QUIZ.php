<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="quiz-container">
        <h1>General Knowledge Quiz</h1>
        <form action="#" method="post" id="quizForm">
            <div class="question-block">
                <p class="question">1. What is the capital of France?</p>
                <input type="radio" id="q1a" name="q1" value="Paris">
                <label for="q1a">Paris</label><br>
                <input type="radio" id="q1b" name="q1" value="London">
                <label for="q1b">London</label><br>
                <input type="radio" id="q1c" name="q1" value="Rome">
                <label for="q1c">Rome</label><br>
            </div>

            <div class="question-block">
                <p class="question">2. Which planet is known as the Red Planet?</p>
                <input type="radio" id="q2a" name="q2" value="Earth">
                <label for="q2a">Earth</label><br>
                <input type="radio" id="q2b" name="q2" value="Mars">
                <label for="q2b">Mars</label><br>
                <input type="radio" id="q2c" name="q2" value="Jupiter">
                <label for="q2c">Jupiter</label><br>
            </div>

            <button type="submit">Submit Quiz</button>
        </form>
    </div>
</body>
</html>