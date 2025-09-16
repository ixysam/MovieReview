<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

$stmt = $pdo->query("SELECT reviews.*, users.username FROM reviews JOIN users ON reviews.user_id=users.id ORDER BY reviews.created_at DESC");
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Reviews</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Review App</a>
    <span class="text-white">Hello, <?= $_SESSION['username'] ?> | <a href="logout.php" class="text-warning">Logout</a></span>
  </div>
</nav>

<div class="container mt-4">
  <a href="add_review.php" class="btn btn-primary mb-3">+ Add Review</a>
  <?php foreach ($reviews as $r): ?>
    <div class="card mb-3">
      <div class="card-body">
        <h5><?= htmlspecialchars($r['title']) ?> (<?= $r['type'] ?>)</h5>
        <p><?= nl2br(htmlspecialchars($r['review'])) ?></p>
        <p>⭐ <?= $r['rating'] ?>/5 — by <?= htmlspecialchars($r['username']) ?></p>
        <?php if ($r['user_id'] == $_SESSION['user_id']): ?>
          <a href="update_review.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="delete_review.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
</body>
</html>
