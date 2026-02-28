<?php
session_start();
include('includes/db.php');

$searchTerm = trim($_GET['query'] ?? '');

$results = [];

if (!empty($searchTerm)) {
  $stmt = $conn->prepare("
    SELECT threads.*, users.username, categories.name AS category_name
    FROM threads
    JOIN users ON threads.user_id = users.id
    JOIN categories ON threads.category_id = categories.id
    WHERE threads.title LIKE ? OR threads.body LIKE ?
    ORDER BY threads.created_at DESC
  ");

  $likeTerm = '%' . $searchTerm . '%';
  $stmt->bind_param("ss", $likeTerm, $likeTerm);
  $stmt->execute();
  $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Results - SportSphere</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="mb-4">Search Results for "<strong><?= htmlspecialchars($searchTerm) ?></strong>"</h2>

  <?php if (!empty($searchTerm) && $results && $results->num_rows > 0): ?>
    <?php while ($thread = $results->fetch_assoc()): ?>
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">
            <a href="thread.php?id=<?= $thread['id'] ?>" class="text-decoration-none">
              <?= htmlspecialchars($thread['title']) ?>
            </a>
          </h5>
          <p class="card-text"><?= nl2br(htmlspecialchars($thread['body'])) ?></p>
          <small class="text-muted">
            Posted by <?= htmlspecialchars($thread['username']) ?> in <?= htmlspecialchars($thread['category_name']) ?>
            on <?= date('Y-m-d H:i', strtotime($thread['created_at'])) ?>
          </small>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <div class="alert alert-info">
      No threads found for "<strong><?= htmlspecialchars($searchTerm) ?></strong>".
    </div>
  <?php endif; ?>

  <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
