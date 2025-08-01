<?php
include 'db_connect.php';

$quiz_id = $_GET['quiz_id'];
$question_limit = 10;

$sql = "SELECT * FROM questions WHERE quiz_id = $quiz_id ORDER BY RAND() LIMIT $question_limit";
$result = mysqli_query($conn, $sql);

$questions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $options = [$row['option1'], $row['option2'], $row['option3'], $row['option4']];
    shuffle($options);
    $row['shuffled_options'] = $options;
    $questions[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Start Quiz</title>
    <style>
        .question-box { display: none; }
        .active-question { display: block; }
        .side-panel {
            position: fixed;
            left: 0;
            top: 80px;
            width: 100px;
            padding: 10px;
        }
        .question-button {
            display: block;
            margin: 5px 0;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .answered {
            background-color: #28a745;
            color: white;
        }
        .unanswered {
            background-color: #ccc;
        }
    </style>
</head>
<body>

<div class="side-panel">
    <?php foreach ($questions as $index => $q): ?>
        <button class="question-button unanswered" onclick="showQuestion(<?= $index ?>)" id="btn<?= $index ?>">
            Q<?= $index + 1 ?>
        </button>
    <?php endforeach; ?>
</div>

<div style="margin-left: 120px; padding: 20px;">
    <form id="quizForm" method="post" action="submit_quiz.php">
        <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">

        <div id="timer" style="font-size: 20px; font-weight: bold;">Time: 10:00</div>

        <?php foreach ($questions as $index => $q): ?>
            <div class="question-box <?= $index == 0 ? 'active-question' : '' ?>" id="question<?= $index ?>">
                <p><strong>Q<?= $index + 1 ?>. <?= $q['question'] ?></strong></p>
                <?php foreach ($q['shuffled_options'] as $opt): ?>
                    <label>
                        <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt ?>" onchange="markAnswered(<?= $index ?>)">
                        <?= $opt ?>
                    </label><br>
                <?php endforeach; ?>

                <div style="margin-top: 10px;">
                    <?php if ($index < count($questions) - 1): ?>
                        <button type="button" onclick="nextQuestion(<?= $index + 1 ?>)">Next</button>
                    <?php else: ?>
                        <button type="submit">Submit Quiz</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </form>
</div>

<script>
    function showQuestion(index) {
        const boxes = document.querySelectorAll('.question-box');
        boxes.forEach(box => box.classList.remove('active-question'));
        document.getElementById('question' + index).classList.add('active-question');
    }

    function nextQuestion(index) {
        showQuestion(index);
    }

    function markAnswered(index) {
        document.getElementById('btn' + index).classList.remove('unanswered');
        document.getElementById('btn' + index).classList.add('answered');
    }

    // Timer logic
    let totalSeconds = 600;
    const timerDisplay = document.getElementById('timer');

    function updateTimer() {
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        timerDisplay.textContent = `Time: ${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        if (totalSeconds <= 0) {
            clearInterval(timer);
            document.getElementById('quizForm').submit();
        } else {
            totalSeconds--;
        }
    }

    const timer = setInterval(updateTimer, 1000);
</script>

</body>
</html>
