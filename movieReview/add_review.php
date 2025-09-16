<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'];
    $title = $_POST['title'];
    $review = $_POST['review'];
    $rating = $_POST['rating'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, type, title, review, rating) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $type, $title, $review, $rating]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Review</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-sm p-4">
    <h3 class="mb-3">Add Review</h3>
    
    <!-- ✅ Form with JS validation + char counter -->
    <form method="post" onsubmit="return validateReviewForm()">
        <!-- Movie / Book selector -->
        <select name="type" class="form-select mb-3">
            <option value="movie">Movie</option>
            <option value="book">Book</option>
        </select>

        <!-- Title -->
        <input type="text" id="title" name="title" placeholder="Enter title" class="form-control mb-3">

        <!-- Review textarea with live char counter -->
        <textarea id="review" name="review" class="form-control mb-1" rows="4" oninput="updateCharCount()"></textarea>
        <small id="charCount">0 / 500</small><br>

        <!-- Rating -->
        <input type="number" id="rating" name="rating" min="1" max="5" class="form-control mb-3" placeholder="Rating (1-5)">

        <!-- Submit button -->
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</div>

<!-- ✅ Link JavaScript -->
<script src="script.js"></script>
</body>
</html>
