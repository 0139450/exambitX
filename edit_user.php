<?php
// edit_user.php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch existing user data
    $result = mysqli_query($conn, "SELECT * FROM student WHERE sid = $id");
    $user = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newUsername = $_POST['username'];
    $updateQuery = "UPDATE student SET username = '$newUsername' WHERE sid = $id";

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: view_users.php");
        exit();
    } else {
        echo "Error updating user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Edit User</h3>
    <form method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" value="<?php echo $user['username']; ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="view_users.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
