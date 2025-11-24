<?php
$servername = "localhost:3306"; 
$username = "root"; 
$password = ""; 
$db_name = "miniproject";

// Database connection
$conn = new mysqli($servername, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form values
$x = $_POST['username'];
$y = $_POST['password'];

// Insert query
$sql = "INSERT INTO login (username, password) VALUES ('$x', '$y')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>Login data stored successfully!</h2>";
    echo "<a href='login.html'>Go Back</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
