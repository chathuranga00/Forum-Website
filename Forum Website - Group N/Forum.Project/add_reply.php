<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "You must be logged in to reply.";
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thread_id = filter_input(INPUT_POST, 'thread_id', FILTER_VALIDATE_INT);
    $body = trim($_POST['body']);
    $user_id = $_SESSION['user_id'];

    if (!$thread_id || empty($body)) {
        $_SESSION['error'] = "Invalid reply data.";
        header("Location: thread.php?id=" . $thread_id);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO replies (thread_id, user_id, body) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $thread_id, $user_id, $body);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Reply posted successfully.";
    } else {
        $_SESSION['error'] = "Error posting reply: " . $conn->error;
    }

    header("Location: thread.php?id=" . $thread_id);
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>
