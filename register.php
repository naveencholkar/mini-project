<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$db_name = "miniproject";

$conn = new mysqli($servername, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$x = $_POST['name'];
$y = $_POST['email'];
$z = $_POST['password'];

$sql = "INSERT INTO register (name, email, password) VALUES ('$x', '$y', '$z')";

if ($conn->query($sql) === TRUE) {
    echo "Registration Successful! <a href='login.html'>Click here to login</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
