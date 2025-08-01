<?php
session_start();

// Use a fallback if student_username is not set
$username = isset($_SESSION['student_username']) ? $_SESSION['student_username'] : 'Student';

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - ExambitX</title>
</head>
<body>
    <h1>Welcome to Student Dashboard!</h1>
    <p>You are logged in as: <?php echo $username; ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>
