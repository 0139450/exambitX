<?php
// delete_quiz.php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $quiz_id = $_GET['id'];
    $query = "DELETE FROM quizzes WHERE id = $quiz_id";
    mysqli_query($conn, $query);
}

header("Location: manage_quizzes.php");
exit();
?>
