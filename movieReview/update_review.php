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
    $title = $_POST['title'];
    $reviewText = $_POST['review'];
    $rating = $_POST['rating'];

    $stmt = $pdo->prepare("UPDATE reviews SET title=?, review=?, rating=? WHERE id=? AND user_id=?");
    $stmt->execute([$title, $reviewText, $rating, $id, $_SESSION['user_id']]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Update Review</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow-sm">
    <h3>Edit Review</h3>
    <form method="post" onsubmit="return validateReviewForm()">
      <input type="text" id="title" name="title" class="form-control mb-2" value="<?= htmlspecialchars($review['title']) ?>">
      <textarea id="review" name="review" class="form-control mb-2" rows="4" oninput="updateCharCount()"><?= htmlspecialchars($review['review']) ?></textarea>
      <small id="charCount">0 / 500</small><br>
      <input type="number" id="rating" name="rating" class="form-control mb-2" min="1" max="5" value="<?= $review['rating'] ?>">
      <button class="btn btn-success">Update</button>
    </form>
  </div>
</div>
<script src="script.js"></script>
</body>
</html>
