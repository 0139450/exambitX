<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

$totalScore = 0;

// Check if answers were submitted
if (isset($_POST['answer']) && is_array($_POST['answer'])) {
    $selectedAnswers = $_POST['answer'];

    foreach ($selectedAnswers as $qid => $selectedAnswer) {
        // If the answer is already A/B/C/D — no mapping needed
        $selectedAnswerAlpha = $selectedAnswer;

        $query = "SELECT correct_option FROM answer WHERE qid = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $qid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $correctAnswer = $result->fetch_assoc()['correct_option'];

            if ($selectedAnswerAlpha === $correctAnswer) {
                $totalScore++;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Result - ExambitX</title>
    <style>
        body {
            background: #f4f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .result-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 {
            color: #4CAF50;
            margin-bottom: 10px;
        }

        p {
            font-size: 18px;
            color: #333;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 25px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
        }

        a:hover {
            background: #45a049;
        }
    </style>
</head>
<body>

<div class="result-container">
    <h1>🎉 Quiz Completed!</h1>
    <p>Your total score is: <strong><?php echo $totalScore; ?></strong></p>
    <a href="student_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
