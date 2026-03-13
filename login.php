<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fish"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if username and password are sent via POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['username']) && isset($_POST['password'])) {
    $user = trim($_POST['username']);
    $pass = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Assuming the password is hashed during registration with password_hash()
        if (password_verify($pass, $row['password_hash'])) { 
            $_SESSION['username'] = $user;
            header("Location: index.php"); // Redirect to homepage or dashboard
            exit();
        } else {
            echo "<script>alert('Invalid password!'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found! Please sign up.'); window.location.href='signup.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Please enter both username and password.'); window.location.href='login.html';</script>";
}

$conn->close();
?>
