<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id'])) {
  $_SESSION['error'] = "You must be logged in to post a thread.";
  header("Location: login.php");
  exit;
}

$categorySlug = strtolower(trim($_GET['category'] ?? ''));

$stmt = $conn->prepare("SELECT id, name FROM categories WHERE LOWER(name) = ?");
$stmt->bind_param("s", $categorySlug);
$stmt->execute();
$categoryResult = $stmt->get_result();
$category = $categoryResult->fetch_assoc();

if (!$category) {
  echo "<div class='container mt-5 alert alert-danger'>Invalid category.</div>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $body = trim($_POST['body']);
  $user_id = $_SESSION['user_id'];
  $category_id = $category['id'];

  if (empty($title) || empty($body)) {
    $error = "Title and body are required.";
  } else {
    $stmt = $conn->prepare("INSERT INTO threads (title, body, user_id, category_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $title, $body, $user_id, $category_id);

    if ($stmt->execute()) {
      $_SESSION['success'] = "Thread created successfully!";
      header("Location: {$categorySlug}.php");
      exit;
    } else {
      $error = "Failed to create thread. Please try again.";
    }
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $body = trim($_POST['body']);
  $user_id = $_SESSION['user_id'];
  $category_id = $category['id'];

  if (empty($title) || empty($body)) {
    $error = "Title and body are required.";
  } else {
    $stmt = $conn->prepare("INSERT INTO threads (title, body, user_id, category_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $title, $body, $user_id, $category_id);
    if ($stmt->execute()) {
      $_SESSION['success'] = "Thread created successfully!";
      header("Location: {$categorySlug}.php"); 
      exit;
    } else {
      $error = "Failed to create thread: " . $stmt->error;
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Thread - <?= htmlspecialchars($category['name']) ?> | SportSphere</title>
  <link rel="icon" href="Uploads/images/logo.png" type="image/png">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Roboto Condensed', sans-serif;
    }
  </style>
</head>
<body>

<!-- Navbar-->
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
  <h2 class="mb-4">Start a New Thread in <strong><?= htmlspecialchars($category['name']) ?></strong></h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  
  <!-- Thread form -->
  <form action="" method="POST">
    <div class="mb-3">
      <label for="title" class="form-label">Thread Title</label>
      <input type="text" name="title" id="title" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="body" class="form-label">Content</label>
      <textarea name="body" id="body" class="form-control" rows="6" required></textarea>
    </div>

    <button type="submit" class="btn btn-dark">Post Thread</button>
    <a href="<?= $categorySlug ?>.php" class="btn btn-outline-secondary ms-2">Cancel</a>
  </form>
</div>

<!-- Footer -->
  <footer class="bg-dark text-light text-center py-4 mt-5">
    <h5>Developed by <a href="aboutus.html" class="text-info">Group N</a></h5>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
