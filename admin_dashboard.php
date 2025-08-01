<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<?php include 'db_connection.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ExambitX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <a class="navbar-brand" href="admin_dashboard.php">ExambitX Admin</a>
        <div class="ms-auto">
            <a href="logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </nav>

    <!-- Main Dashboard -->
    <div class="container my-5">
        <h2 class="text-center mb-4">Welcome to the Admin Dashboard</h2>

        <div class="row g-4">

            <!-- View Users -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">View Users</h5>
                        <p class="card-text">See all registered users and their details.</p>
                        <a href="view_users.php" class="btn btn-primary">View Users</a>
                    </div>
                </div>
            </div>

            <!-- Manage Quizzes -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">Manage Quizzes</h5>
                        <p class="card-text">Create, update or delete quizzes.</p>
                        <a href="manage_quizzes.php" class="btn btn-success">Manage Quizzes</a>
                    </div>
                </div>
            </div>

            <!-- View Scores -->
            <div class="col-md-4">
                <div class="card shadow-sm h-100 text-center">
                    <div class="card-body">
                        <h5 class="card-title">View Scores</h5>
                        <p class="card-text">Check scores of students and quiz results.</p>
                        <a href="view_scores.php" class="btn btn-warning">View Scores</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-3 bg-dark text-white mt-5">
        &copy; <?php echo date("Y"); ?> ExambitX
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
