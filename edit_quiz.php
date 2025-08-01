<?php
include 'db_connection.php';

$id = $_GET['id'];

// Fetch the quiz data
$query = "SELECT * FROM quiz WHERE qid = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$quiz = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subid = $_POST['subid'];
    $conducted_by = $_POST['conducted_by'];

    // Update quiz in the database
    $update_query = "UPDATE quiz SET subid = ?, conducted_by = ? WHERE qid = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("ssi", $subid, $conducted_by, $id);

    if ($update_stmt->execute()) {
        echo "Quiz updated successfully!";
    } else {
        echo "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
}
?>

<h1>Edit Quiz</h1>
<form method="POST" action="">
    <label for="subid">Subject ID:</label>
    <input type="text" name="subid" value="<?php echo $quiz['subid']; ?>" required><br>
    
    <label for="conducted_by">Conducted By:</label>
    <input type="text" name="conducted_by" value="<?php echo $quiz['conducted_by']; ?>" required><br>
    
    <input type="submit" value="Update Quiz">
</form>
