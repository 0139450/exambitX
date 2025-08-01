<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connection.php'; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $question = $_POST['question'];
    $opt_a = $_POST['opt_a'];
    $opt_b = $_POST['opt_b'];
    $opt_c = $_POST['opt_c'];
    $opt_d = $_POST['opt_d'];
    $correct_option = $_POST['correct_option'];

    // Use prepared statements to avoid SQL injection
    $query = "INSERT INTO question (question_text, opt_a, opt_b, opt_c, opt_d, correct_option) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $question, $opt_a, $opt_b, $opt_c, $opt_d, $correct_option);

    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?message=Question+added+successfully");
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>
