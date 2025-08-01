<?php
session_start();
include 'db_connection.php';

// Fetch all questions
$stmt = $conn->prepare("SELECT * FROM question");
$stmt->execute();
$result = $stmt->get_result();

$questions = [];
while ($row = $result->fetch_assoc()) {
    $questions[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ExambitX Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
        }

        .sidebar {
            width: 20%;
            padding: 10px;
            background-color: #f0f0f0;
            height: 100vh;
            overflow-y: auto;
        }

        .question-area {
            width: 80%;
            padding: 20px;
        }

        .question-container {
            display: none;
        }

        .active-question {
            display: block;
        }

        .sidebar button {
            width: 40px;
            height: 40px;
            margin: 5px;
            font-weight: bold;
            border: none;
            border-radius: 50%;
            cursor: pointer;
        }

        .answered {
            background-color: #4CAF50;
            color: white;
        }

        .unanswered {
            background-color: #f44336;
            color: white;
        }

        .timer {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin-bottom: 20px;
        }

        .next-btn {
            margin-top: 10px;
        }
    </style>
    <script>
        let currentQuestion = 0;
        let totalQuestions = <?php echo count($questions); ?>;
        let answers = Array(totalQuestions).fill(null);
        let timerDuration = 10 * 60; // 10 minutes

        function showQuestion(index) {
            for (let i = 0; i < totalQuestions; i++) {
                document.getElementById("q" + i).classList.remove("active-question");
            }
            document.getElementById("q" + index).classList.add("active-question");
            currentQuestion = index;
        }

        function saveAnswer(qIndex, value) {
            answers[qIndex] = value;
            updateNavButton(qIndex);
        }

        function updateNavButton(qIndex) {
            let btn = document.getElementById("nav" + qIndex);
            if (answers[qIndex] !== null) {
                btn.className = "answered";
            } else {
                btn.className = "unanswered";
            }
        }

        function goToNext() {
            if (currentQuestion < totalQuestions - 1) {
                showQuestion(currentQuestion + 1);
            }
        }

        function startTimer() {
            let timer = document.getElementById('timer');
            let interval = setInterval(function () {
                let minutes = Math.floor(timerDuration / 60);
                let seconds = timerDuration % 60;
                timer.textContent = `Time Left: ${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
                if (--timerDuration < 0) {
                    clearInterval(interval);
                    alert("Time's up! Submitting quiz.");
                    document.getElementById("quizForm").submit();
                }
            }, 1000);
        }

        window.onload = function () {
            showQuestion(0);
            startTimer();
        };
    </script>
</head>
<body>
    <div class="timer" id="timer"></div>
    <div class="container">
        <div class="sidebar">
            <?php foreach ($questions as $index => $q): ?>
                <button id="nav<?= $index ?>" class="unanswered" onclick="showQuestion(<?= $index ?>)"><?= $index + 1 ?></button>
            <?php endforeach; ?>
        </div>
        <div class="question-area">
            <form method="post" action="submit_quiz.php" id="quizForm">
                <?php foreach ($questions as $index => $q): ?>
                    <div class="question-container" id="q<?= $index ?>">
                        <p><strong>Q<?= $index + 1 ?>. <?= $q['question_text'] ?></strong></p>
                        <input type="radio" name="answer[<?= $q['qid'] ?>]" value="A" onclick="saveAnswer(<?= $index ?>, 'A')"> <?= $q['opt_a'] ?><br>
                        <input type="radio" name="answer[<?= $q['qid'] ?>]" value="B" onclick="saveAnswer(<?= $index ?>, 'B')"> <?= $q['opt_b'] ?><br>
                        <input type="radio" name="answer[<?= $q['qid'] ?>]" value="C" onclick="saveAnswer(<?= $index ?>, 'C')"> <?= $q['opt_c'] ?><br>
                        <input type="radio" name="answer[<?= $q['qid'] ?>]" value="D" onclick="saveAnswer(<?= $index ?>, 'D')"> <?= $q['opt_d'] ?><br>

                        <?php if ($index < count($questions) - 1): ?>
                            <button type="button" class="next-btn" onclick="goToNext()">Next</button>
                        <?php else: ?>
                            <br><br>
                            <input type="submit" value="Submit Quiz">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </form>
        </div>
    </div>
</body>
</html>
