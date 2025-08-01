<?php
include 'db_connection.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subid = $_POST['subid'];
    $conducted_by = $_POST['conducted_by'];

    $query = "INSERT INTO quiz (subid, conducted_by) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $subid, $conducted_by);

    if ($stmt->execute()) {
        $success = "✅ New quiz added successfully!";
    } else {
        $error = "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Quiz | ExambitX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4 rounded">
        <h2 class="text-center mb-4 text-primary">📋 Add New Quiz</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label for="subid" class="form-label">Subject ID</label>
                <input type="text" class="form-control" id="subid" name="subid" required>
            </div>

            <div class="mb-3">
                <label for="conducted_by" class="form-label">Conducted By</label>
                <input type="text" class="form-control" id="conducted_by" name="conducted_by" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Add Quiz</button>
        </form>
    </div>
</div>

</body>
</html>
