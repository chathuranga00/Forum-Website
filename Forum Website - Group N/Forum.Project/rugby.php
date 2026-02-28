<?php
session_start();
include('includes/db.php');

// Get category ID for Boxing (assuming it's 1)
$category_id = 4;

// Initialize $threads as empty result to prevent undefined variable errors
$threads = false;

// Fetch category name
$category = ['name' => 'Boxing']; // Default fallback
$category_query = "SELECT name FROM categories WHERE id = ?";
if ($category_stmt = $conn->prepare($category_query)) {
    $category_stmt->bind_param("i", $category_id);
    $category_stmt->execute();
    $category_result = $category_stmt->get_result();
    if ($category_result) {
        $category = $category_result->fetch_assoc() ?? $category;
    }
}

// Fetch threads with proper error handling
$threads_query = "SELECT threads.*, users.username 
                 FROM threads 
                 JOIN users ON threads.user_id = users.id 
                 WHERE threads.category_id = ?
                 ORDER BY threads.created_at DESC";

if ($threads_stmt = $conn->prepare($threads_query)) {
    $threads_stmt->bind_param("i", $category_id);
    if ($threads_stmt->execute()) {
        $threads = $threads_stmt->get_result();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rugby - SportSphere</title>
    <link rel="icon" href="Uploads/images/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
      body {
        font-family: 'Roboto Condensed', sans-serif;
      }
      .thread-card {
        margin-bottom: 20px;
      }
      .comment-box {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      border-left: 3px solid #0d6efd;
      margin-bottom: 15px;
      }
      .comment-box p {
          margin-bottom: 5px;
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

  <!-- Page Content -->
  <div class="container mt-5">

    <!-- Display success message if thread was created -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
      <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold">Rugby Discussions</h2>
      <a href="new_thread.php?category=rugby" class="btn btn-dark">Start New Thread</a>
    </div>

    <!-- Thread List -->
    <?php if ($threads && $threads->num_rows > 0): ?>
        <?php while($thread = $threads->fetch_assoc()): ?>
            <div class="card thread-card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="thread.php?id=<?= $thread['id'] ?>" class="text-decoration-none">
                            <?= htmlspecialchars($thread['title']) ?>
                        </a>
                    </h5>
                    <p class="card-text"><?= nl2br(htmlspecialchars($thread['body'])) ?></p>
                    <small class="text-muted">
                        Posted by <strong><?= htmlspecialchars($thread['username']) ?></strong> 
                        on <?= date('Y-m-d H:i', strtotime($thread['created_at'])) ?>
                    </small>
                </div>
              </div>
              <br>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">
            No threads yet in <?= htmlspecialchars($category['name']) ?>. Be the first to post!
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