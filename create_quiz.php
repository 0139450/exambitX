<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Quiz | Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }

        .container {
            max-width: 600px;
            background: #fff;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        form input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            color: #fff;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }

        nav {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        nav a {
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Create a New Quiz</h1>
        <form action="save_quiz.php" method="POST">
            <label for="question">Question:</label>
            <input type="text" id="question" name="question" placeholder="Enter your question here" required>

            <label for="options">Options (comma-separated):</label>
            <input type="text" id="options" name="options" placeholder="Option1,Option2,Option3,Option4" required>

            <button type="submit">Save Quiz</button>
        </form>

        <nav>
            <a href="admin_dashboard.php">← Back to Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>

    <footer>
        &copy; <?php echo date("Y"); ?> exambitX. All rights reserved.
    </footer>
</body>
</html>
