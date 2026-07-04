<?php
session_start();
include 'config.php';

// Check if photo id is given
if (!isset($_GET['id'])) {
    die("❌ Photo not found.");
}
$photo_id = intval($_GET['id']);

// Fetch photo details
$stmt = $conn->prepare("SELECT p.id, p.file_path, p.caption, u.name, u.id as user_id 
                        FROM photos p 
                        JOIN users u ON p.user_id = u.id 
                        WHERE p.id = ?");
$stmt->bind_param("i", $photo_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Photo not found.");
}
$photo = $result->fetch_assoc();
$stmt->close();

// Count likes
$likesResult = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE photo_id=$photo_id");
$likeCount = $likesResult->fetch_assoc()['total'];

// Get comments
$comments = $conn->query("SELECT c.comment, c.created_at, u.name 
                          FROM comments c 
                          JOIN users u ON c.user_id = u.id 
                          WHERE c.photo_id=$photo_id 
                          ORDER BY c.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Photo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-4">
  <!-- Photo -->
  <div class="card shadow-sm">
    <img src="<?php echo $photo['file_path']; ?>" class="card-img-top" alt="Photo">
    <div class="card-body">
      <h5 class="card-title"><?php echo $photo['name']; ?></h5>
      <p class="card-text"><?php echo $photo['caption']; ?></p>

      <!-- Like + Share -->
      <form action="like.php" method="POST" style="display:inline;">
        <input type="hidden" name="photo_id" value="<?php echo $photo['id']; ?>">
        <button type="submit" class="btn btn-outline-danger">❤️ Like (<?php echo $likeCount; ?>)</button>
      </form>

      <button class="btn btn-outline-secondary" 
              onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied!');">
        🔗 Share
      </button>
    </div>
  </div>

  <!-- Comments -->
  <div class="mt-4">
    <h5>Comments</h5>

    <?php if ($comments->num_rows > 0): ?>
      <?php while ($c = $comments->fetch_assoc()): ?>
        <div class="border p-2 rounded mb-2">
          <strong><?php echo $c['name']; ?></strong>: 
          <?php echo $c['comment']; ?><br>
          <small class="text-muted"><?php echo $c['created_at']; ?></small>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No comments yet.</p>
    <?php endif; ?>

    <!-- Add Comment -->
    <?php if (isset($_SESSION['user_id'])): ?>
      <form action="comment.php" method="POST" class="mt-3">
        <input type="hidden" name="photo_id" value="<?php echo $photo['id']; ?>">
        <textarea name="comment" class="form-control" rows="2" placeholder="Write a comment..." required></textarea>
        <button type="submit" class="btn btn-primary mt-2">Post Comment</button>
      </form>
    <?php else: ?>
      <p><a href="login.php">Login</a> to comment.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
