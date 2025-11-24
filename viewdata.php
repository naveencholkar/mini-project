<!DOCTYPE html>
<html>
<head>
<title>View Database Records</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f2f2f2;
        padding: 30px;
    }
    h2 {
        color: #003366;
        text-align: center;
    }
    table {
        width: 80%;
        margin: 20px auto;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 0 10px #aaa;
    }
    th, td {
        padding: 12px;
        border: 1px solid #555;
        text-align: center;
    }
    th {
        background: #003366;
        color: white;
    }
</style>
</head>

<body>

<h2>REGISTER TABLE DATA</h2>

<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$db_name = "miniproject";

$conn = new mysqli($servername, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// FETCH REGISTER TABLE
$reg_sql = "SELECT * FROM register";
$reg_result = $conn->query($reg_sql);

echo "<table>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Password</th></tr>";

if ($reg_result->num_rows > 0) {
    while ($row = $reg_result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>".$row['password']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No data found</td></tr>";
}

echo "</table>";

echo "<h2>LOGIN TABLE DATA</h2>";

// FETCH LOGIN TABLE
$login_sql = "SELECT * FROM login";
$login_result = $conn->query($login_sql);

echo "<table>";
echo "<tr><th>ID</th><th>Username</th><th>Password</th></tr>";

if ($login_result->num_rows > 0) {
    while ($row = $login_result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['username']."</td>
                <td>".$row['password']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No data found</td></tr>";
}

echo "</table>";

$conn->close();
?>

</body>
</html>
