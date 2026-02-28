<?php
session_start();
include('includes/db.php');

// Get thread ID from URL
$thread_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$thread_id) {
  echo "<div class='container mt-5 alert alert-danger'>Invalid thread ID.</div>";
  exit;
}

// Fetch thread
$stmt = $conn->prepare("SELECT t.*, u.username FROM threads t JOIN users u ON t.user_id = u.id WHERE t.id = ?");
$stmt->bind_param("i", $thread_id);
$stmt->execute();
$result = $stmt->get_result();
$thread = $result->fetch_assoc();

if (!$thread) {
  echo "<div class='container mt-5 alert alert-warning'>Thread not found.</div>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($thread['title']) ?> - SportSphere</title>
  <link rel="icon" href="Uploads/images/logo.png" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto Condensed', sans-serif;
    }
    .comment-box {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      border-left: 3px solid #0d6efd;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

<!-- Navigation bar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="Uploads/images/logo.png" alt="Logo" height="60" style="margin-top: -10px; margin-bottom: -10px;"/>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- navigation links -->
      <div class="collapse navbar-collapse justify-content-center" id="navbarContent">
        <ul class="navbar-nav" style="gap: 20px;">
          <li class="nav-item"><a class="nav-link active" href="index.php">HOME</a></li>
          <li class="nav-item"><a class="nav-link" href="gallery.html">GALLERY</a></li>
          <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="False">CATEGORIES</a>
          <ul class="dropdown-menu" arialebelledby="categoriesDropdown">
            <li><a class="dropdown-item" href="boxing.php">Boxing</a></li>
            <li><a class="dropdown-item" href="cricket.php">Cricket</a></li>
            <li><a class="dropdown-item" href="football.php">Football</a></li>
            <li><a class="dropdown-item" href="rugby.php">Rugby</a></li>
            <li><a class="dropdown-item" href="formula1.php">Formula 1</a></li>
            <li><a class="dropdown-item" href="basketball.php">Basketball</a></li>
          </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="sitemap.html">SITE MAP</a></li>
          <li class="nav-item"><a class="nav-link" href="aboutus.html">ABOUT US</a></li>
        </ul>
      </div>

      <!-- Search bar -->
      <div class="d-flex aligns-items-center" style="gap: 1.5rem;">
        <form class="d-flex" method="GET" action="search.php" >
          <input class="form-control me-2" type="search" name="query" placeholder="Search categories..."/>
          <button class="btn btn-outline-light" type="submit">Search</button>
        </form>

        <!-- logout button -->
        <a href="login.php" class="btn btn-danger">Logout</a>
      </div>

    </div>
  </nav>

<div class="container mt-5">

  <!-- Thread Title -->
  <h2><?= htmlspecialchars($thread['title']) ?></h2>
  <p class="text-muted">By <strong><?= htmlspecialchars($thread['username']) ?></strong> on <?= date('Y-m-d H:i', strtotime($thread['created_at'])) ?></p>
  <div class="mb-4">
    <p><?= nl2br(htmlspecialchars($thread['body'])) ?></p>
  </div>

  <!-- Display success or error messages -->
  <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
  <?php elseif (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
  <?php endif; ?>

  <!-- Replies -->
  <h5 class="mt-4">Replies</h5>
  <?php
    $replies_stmt = $conn->prepare("SELECT r.*, u.username FROM replies r JOIN users u ON r.user_id = u.id WHERE r.thread_id = ? ORDER BY r.created_at ASC");
    $replies_stmt->bind_param("i", $thread_id);
    $replies_stmt->execute();
    $replies = $replies_stmt->get_result();

    if ($replies->num_rows > 0):
      while ($reply = $replies->fetch_assoc()):
  ?>
    <div class="comment-box">
      <p><?= nl2br(htmlspecialchars($reply['body'])) ?></p>
      <small class="text-muted">By <?= htmlspecialchars($reply['username']) ?> on <?= date('Y-m-d H:i', strtotime($reply['created_at'])) ?></small>
    </div>
  <?php endwhile; else: ?>
    <p>No replies yet. Be the first to comment!</p>
  <?php endif; ?>

  <!-- Comment form -->
  <?php if (isset($_SESSION['user_id'])): ?>
    <form action="add_reply.php" method="POST" class="mt-4">
      <input type="hidden" name="thread_id" value="<?= $thread_id ?>">
      <div class="mb-3">
        <textarea name="body" class="form-control" rows="3" placeholder="Write a reply..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Post Reply</button>
    </form>
  <?php else: ?>
    <div class="alert alert-info mt-3">
      <a href="login.php" class="alert-link">Log in</a> to post a reply.
    </div>
  <?php endif; ?>
</div>

<!-- Footer -->
  <footer class="bg-dark text-light text-center py-4 mt-5">
    <h5>Developed by <a href="aboutus.html" class="text-info">Group N</a></h5>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
