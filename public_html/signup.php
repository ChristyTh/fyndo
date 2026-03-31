<?php

 // Setting error reporting to all errors
 error_reporting(E_ALL);
 ini_set('display_errors', 1);
 

require_once 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $fName = $_POST['fName'];
    $lName = $_POST['lName'];

    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, fName, lName) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $hashed_password, $fName, $lName]);

    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
</head>
<body>
    <h2>Sign Up</h2>
    <form method="post" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <label>First Name:</label><br>
        <input type="text" name="fName" required><br><br>
        <label>Last Name:</label><br>
        <input type="text" name="lName" required><br><br>
        <input type="submit" value="Sign Up">
    </form>
</body>
</html>
