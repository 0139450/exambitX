<?php
// view_scores.php
include 'db_connection.php';

$query = "SELECT r.resultid, s.username, r.score, q.subid 
          FROM results r 
          JOIN student s ON r.sid = s.sid 
          JOIN quiz q ON r.qid = q.qid";

$result = mysqli_query($conn, $query);

echo "<h1>View Scores</h1>";
echo "<table>";
echo "<tr><th>Result ID</th><th>Student Username</th><th>Score</th><th>Quiz ID</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>{$row['resultid']}</td>";
    echo "<td>{$row['username']}</td>";
    echo "<td>{$row['score']}</td>";
    echo "<td>{$row['subid']}</td>";
    echo "</tr>";
}

echo "</table>";

// ✅ Add this at the bottom
echo '<br><a href="student_dashboard.php" class="btn">Back to Dashboard</a>';
?>
