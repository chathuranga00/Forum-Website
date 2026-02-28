<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = "Invalid request";
    header("Location: ../register.php");
    exit;
}

$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// validation
if (strlen($username) < 3) {
    $_SESSION['error'] = "Username must be at least 3 characters";
    header("Location: ../register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email format";
    header("Location: ../register.php");
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['error'] = "Password must be at least 8 characters";
    header("Location: ../register.php");
    exit;
}

// Check for existing user
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $email);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    $_SESSION['error'] = "Username or email already exists";
    header("Location: ../register.php");
    exit;
}

// Hash and store password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful! Please login.";
    header("Location: ../login.php");
} else {
    $_SESSION['error'] = "Registration failed. Please try again.";
    header("Location: ../register.php");
}
exit;
?>