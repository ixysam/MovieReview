<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM reviews WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
$review = $stmt->fetch();

if (!$review) {
    die("Review not found or not yours.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id=? AND user_id=?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Delete Review</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow-sm">
    <h3>Delete Review</h3>
    <p>Are you sure you want to delete <b><?= htmlspecialchars($review['title']) ?></b>?</p>
    <form method="post" onsubmit="return confirmDelete()">
      <button class="btn btn-danger">Yes, Delete</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
<script src="script.js"></script>
</body>
</html>
