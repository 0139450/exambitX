<?php
// delete_user.php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // DELETE query
    $query = "DELETE FROM student WHERE sid = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: view_users.php"); // Redirect back to users list
        exit();
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
