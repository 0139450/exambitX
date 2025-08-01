
<?php
$servername = "localhost";
$username = "root";
$password = ""; // default password for XAMPP is empty
$database = "exambitx"; // make sure this matches your DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
