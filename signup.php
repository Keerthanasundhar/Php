<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fish"; // Database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    // Check if username already exists
    $check_sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Username already taken! Try another.'); window.location.href='signup.html';</script>";
    } else {
        // Hash password before storing
        $hashed_pass = password_hash($pass, PASSWORD_BCRYPT);
        $insert_sql = "INSERT INTO users (username, password_hash) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("ss", $user, $hashed_pass);

        if ($stmt->execute()) {
            echo "<script>alert('Signup successful! Please login.'); window.location.href='login.html';</script>";
        } else {
            echo "<script>alert('Error during signup. Try again.'); window.location.href='signup.html';</script>";
        }
    }
    $stmt->close();
}

$conn->close();
?>
