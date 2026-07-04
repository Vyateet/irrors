<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>Explore - irrors</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #fafafa;
      overflow-x: hidden;
    }

    /* Instagram-like layout */
    .explore-container {
      display: flex;
      min-height: 100vh;
      padding-top: 0;
    }

    /* LEFT SIDEBAR - Navigation */
    .left-sidebar {
      position: fixed;
      left: 0;
      top: 0;
      width: 260px;
      height: 100vh;
      background: white;
      border-right: 1px solid #dbdbdb;
      padding: 20px 0 30px 0;
      z-index: 100;
      overflow-y: auto;
    }

    /* Logo Section in Sidebar */
    .sidebar-logo {
      padding: 0 16px 20px 16px;
      border-bottom: 1px solid #dbdbdb;
      margin-bottom: 20px;
    }

    .logo-link {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }

    .logo-img {
      height: 40px;
      width: auto;
    }

    .logo-text {
      font-size: 1.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, #000000 0%, #000000 100%);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.5px;
    }

    .logo-text sup {
      font-size: 0.6rem;
      color: #8e8e8e;
    }

    .sidebar-nav {
      padding: 0 12px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 12px 12px;
      margin: 4px 0;
      border-radius: 12px;
      transition: all 0.2s;
      color: #262626;
      text-decoration: none;
      font-weight: 500;
    }

    .nav-item:hover {
      background: #f2f2f2;
      color: #0d6efd;
    }

    .nav-item.active {
      background: #eef2ff;
      color: #0d6efd;
      font-weight: 600;
    }

    .nav-item i {
      font-size: 1.5rem;
      width: 28px;
    }

    .nav-item span {
      font-size: 1rem;
    }

    /* CENTER FEED */
    .center-feed {
      flex: 1;
      margin-left: 260px;
      max-width: calc(100% - 540px);
      padding: 30px 20px 20px 20px;
    }

    /* RIGHT SIDEBAR - Live Animation & Stats */
    .right-sidebar {
      position: fixed;
      right: 0;
      top: 0;
      width: 280px;
      height: 100vh;
      background: white;
      border-left: 1px solid #dbdbdb;
      padding: 30px 16px 30px 16px;
      overflow-y: auto;
      z-index: 100;
    }

    /* Post Card - Instagram Style */
    .post-card {
      background: white;
      border-radius: 16px;
      margin-bottom: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .post-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .post-header {
      padding: 14px 16px;
      display: flex;
      align-items: center;
      gap: 12px;
      border-bottom: 1px solid #efefef;
    }

    .post-avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.2rem;
    }

    .post-user {
      font-weight: 600;
      color: #262626;
      text-decoration: none;
    }

    .post-user:hover {
      color: #0d6efd;
    }

    .post-time {
      font-size: 0.7rem;
      color: #8e8e8e;
      margin-left: auto;
    }

    .post-image {
      width: 100%;
      max-height: 600px;
      object-fit: cover;
      background: #f0f0f0;
    }

    .post-actions {
      padding: 10px 16px;
      display: flex;
      gap: 20px;
    }

    .action-btn {
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      transition: transform 0.2s;
      padding: 8px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn:hover {
      transform: scale(1.05);
      background: #f2f2f2;
    }

    .action-btn span {
      font-size: 0.9rem;
      font-weight: 500;
    }

    .post-caption {
      padding: 0 16px 10px 16px;
    }

    .caption-text {
      font-size: 0.9rem;
      color: #262626;
    }

    .caption-text strong {
      font-weight: 600;
      margin-right: 8px;
    }

    .comment-section {
      padding: 10px 16px 16px 16px;
      border-top: 1px solid #efefef;
      margin-top: 8px;
    }

    .comment-list {
      max-height: 200px;
      overflow-y: auto;
      margin-bottom: 12px;
    }

    .comment-item {
      font-size: 0.85rem;
      margin-bottom: 8px;
    }

    .comment-item strong {
      font-weight: 600;
      margin-right: 8px;
    }

    .comment-form {
      display: flex;
      gap: 10px;
    }

    .comment-input {
      flex: 1;
      border: none;
      padding: 8px 0;
      outline: none;
      background: transparent;
      font-size: 0.85rem;
    }

    .comment-input::placeholder {
      color: #8e8e8e;
    }

    .comment-submit {
      background: none;
      border: none;
      color: #0d6efd;
      font-weight: 600;
      cursor: pointer;
    }

    /* Right Sidebar Animations */
    .error-ticker {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 20px;
      color: white;
    }

    .error-ticker h4 {
      font-size: 1rem;
      margin-bottom: 15px;
    }

    .error-message {
      background: rgba(255,255,255,0.2);
      border-radius: 12px;
      padding: 12px;
      margin-bottom: 12px;
      animation: slideIn 0.5s ease;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(30px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .error-message i {
      margin-right: 8px;
    }

    .error-code {
      font-family: monospace;
      font-size: 0.8rem;
      margin-top: 5px;
      opacity: 0.8;
    }

    .stats-card {
      background: #f8f9fa;
      border-radius: 16px;
      padding: 16px;
      margin-bottom: 16px;
      text-align: center;
    }

    .stats-number {
      font-size: 1.8rem;
      font-weight: 800;
      color: #667eea;
    }

    .stats-label {
      font-size: 0.75rem;
      color: #8e8e8e;
    }

    .trending-tag {
      display: inline-block;
      background: #eef2ff;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      margin: 4px;
      color: #667eea;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 3px;
    }

    /* Responsive */
    @media (max-width: 1100px) {
      .left-sidebar {
        width: 80px;
      }
      .sidebar-logo {
        padding: 0 12px 20px 12px;
      }
      .logo-text {
        display: none;
      }
      .nav-item span {
        display: none;
      }
      .nav-item i {
        font-size: 1.8rem;
      }
      .center-feed {
        margin-left: 80px;
        max-width: calc(100% - 360px);
      }
    }

    @media (max-width: 900px) {
      .right-sidebar {
        display: none;
      }
      .center-feed {
        margin-left: 80px;
        max-width: calc(100% - 80px);
      }
    }

    @media (max-width: 600px) {
      .left-sidebar {
        display: none;
      }
      .center-feed {
        margin-left: 0;
        max-width: 100%;
        padding: 12px;
      }
    }
  </style>
</head>
<body>

<div class="explore-container">
  
  <!-- LEFT SIDEBAR - Navigation with Logo -->
  <div class="left-sidebar">
    <!-- Logo at Top Left -->
    <div class="sidebar-logo">
      <a href="index.php" class="logo-link">
        <img src="logo/logo.png" alt="irrors" class="logo-img" />
        <span class="logo-text">irrors <sup>βeta</sup></span>
      </a>
    </div>
    
    <div class="sidebar-nav">
      <a href="index.php" class="nav-item">
        <i class="bi bi-house-door-fill"></i>
        <span>Home</span>
      </a>
      <a href="explore.php" class="nav-item active">
        <i class="bi bi-compass-fill"></i>
        <span>Explore</span>
      </a>
      <a href="upload.php" class="nav-item">
        <i class="bi bi-plus-square-fill"></i>
        <span>Create</span>
      </a>
      <a href="profile.php" class="nav-item">
        <i class="bi bi-person-circle"></i>
        <span>Profile</span>
      </a>
      <a href="search.php" class="nav-item">
        <i class="bi bi-search"></i>
        <span>Search</span>
      </a>
      <?php if (isset($_SESSION['user_id'])): ?>
      <a href="logout.php" class="nav-item">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
      </a>
      <?php else: ?>
      <a href="login.php" class="nav-item">
        <i class="bi bi-box-arrow-in-right"></i>
        <span>Login</span>
      </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- CENTER FEED - Instagram Style Posts -->
  <div class="center-feed">
    <?php
    $photos = $conn->query("
      SELECT p.id, p.user_id, p.file_path, p.caption, u.name,
        (SELECT COUNT(*) FROM likes l WHERE l.photo_id = p.id) as like_count,
        (SELECT COUNT(*) FROM comments c WHERE c.photo_id = p.id) as comment_count,
        (SELECT COUNT(*) FROM likes l WHERE l.photo_id = p.id AND l.user_id = " . ($_SESSION['user_id'] ?? 0) . ") as user_liked
      FROM photos p
      JOIN users u ON p.user_id = u.id
      ORDER BY p.created_at DESC
    ");

    if ($photos && $photos->num_rows > 0):
      while ($photo = $photos->fetch_assoc()):
        $user_liked = isset($photo['user_liked']) && $photo['user_liked'] > 0;
    ?>
    <div class="post-card" id="photo-<?php echo $photo['id']; ?>">
      <!-- Post Header -->
      <div class="post-header">
        <div class="post-avatar">
          <i class="bi bi-person-fill"></i>
        </div>
        <div>
          <a href="profile.php?user=<?php echo $photo['user_id']; ?>" class="post-user"><?php echo htmlspecialchars($photo['name']); ?></a>
        </div>
        <div class="post-time">
          <i class="bi bi-clock-fill"></i> recent
        </div>
      </div>

      <!-- Post Image -->
      <img src="<?php echo $photo['file_path']; ?>" class="post-image" alt="Post image">

      <!-- Post Actions -->
      <div class="post-actions">
        <button class="action-btn like-btn <?php echo $user_liked ? 'liked' : ''; ?>" data-id="<?php echo $photo['id']; ?>">
          <i class="bi <?php echo $user_liked ? 'bi-heart-fill' : 'bi-heart'; ?>"></i>
          <span id="like-count-<?php echo $photo['id']; ?>"><?php echo $photo['like_count']; ?></span>
        </button>
        <button class="action-btn" data-bs-toggle="collapse" data-bs-target="#comments-<?php echo $photo['id']; ?>">
          <i class="bi bi-chat-fill"></i>
          <span id="comment-count-<?php echo $photo['id']; ?>"><?php echo $photo['comment_count']; ?></span>
        </button>
        <button class="action-btn share-btn" data-url="http://irrors.gt.tc/explore.php#photo-<?php echo $photo['id']; ?>">
          <i class="bi bi-send-fill"></i>
        </button>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $photo['user_id']): ?>
        <form action="delete_photo.php" method="POST" style="display:inline; margin-left: auto;">
          <input type="hidden" name="photo_id" value="<?php echo $photo['id']; ?>">
          <button type="submit" class="action-btn" style="color: #dc3545;" onclick="return confirm('Delete this photo?');">
            <i class="bi bi-trash-fill"></i>
          </button>
        </form>
        <?php endif; ?>
      </div>

      <!-- Caption -->
      <div class="post-caption">
        <p class="caption-text">
          <strong><?php echo htmlspecialchars($photo['name']); ?></strong>
          <?php echo htmlspecialchars($photo['caption']); ?>
        </p>
      </div>

      <!-- Comment Section -->
      <div class="comment-section collapse" id="comments-<?php echo $photo['id']; ?>">
        <div class="comment-list" id="comment-list-<?php echo $photo['id']; ?>">
          <?php
          $comments = $conn->query("
            SELECT c.comment, u.name 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.photo_id = {$photo['id']} 
            ORDER BY c.created_at DESC LIMIT 5
          ");
          if ($comments && $comments->num_rows > 0):
            while ($c = $comments->fetch_assoc()):
          ?>
            <div class="comment-item">
              <strong><?php echo htmlspecialchars($c['name']); ?>:</strong>
              <?php echo htmlspecialchars($c['comment']); ?>
            </div>
          <?php endwhile; else: ?>
            <div class="text-muted small">No comments yet. Be the first!</div>
          <?php endif; ?>
        </div>
        
        <?php if (isset($_SESSION['user_id'])): ?>
        <form class="comment-form" data-id="<?php echo $photo['id']; ?>">
          <input type="text" name="comment" class="comment-input" placeholder="Add a comment..." required>
          <button type="submit" class="comment-submit">Post</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
    <?php
      endwhile;
    else:
    ?>
    <div class="text-center py-5">
      <i class="bi bi-camera-fill" style="font-size: 4rem; color: #ccc;"></i>
      <p class="mt-3 text-muted">No photos found. Be the first to share an error!</p>
      <a href="upload.php" class="btn btn-primary rounded-pill">Upload Now</a>
    </div>
    <?php endif; ?>
  </div>

  <!-- RIGHT SIDEBAR - Live Error Animations -->
  <div class="right-sidebar">
    <div class="error-ticker">
      <h4><i class="bi bi-bug-fill me-2"></i> Live Errors</h4>
      <div id="errorAnimationContainer">
        <div class="error-message">
          <i class="bi bi-exclamation-triangle-fill"></i>
          <strong>404</strong> - Page not found
          <div class="error-code">users reported this error</div>
        </div>
        <div class="error-message">
          <i class="bi bi-database-fill"></i>
          <strong>SQL Error</strong> - Connection timeout
          <div class="error-code">debugging in progress</div>
        </div>
        <div class="error-message">
          <i class="bi bi-bug-fill"></i>
          <strong>JS Error</strong> - undefined variable
          <div class="error-code">fixed by community</div>
        </div>
      </div>
    </div>

    <div class="stats-card">
      <div class="stats-number"><?php echo $photos->num_rows ?? 0; ?></div>
      <div class="stats-label">Total Errors Shared</div>
    </div>

    <div class="stats-card">
      <div class="stats-number">∞</div>
      <div class="stats-label">Solutions Found</div>
    </div>

    <div class="stats-card">
      <h5 class="mb-2" style="font-size: 0.9rem;"><i class="bi bi-tag-fill"></i> Trending Tags</h5>
      <div>
        <span class="trending-tag">#JavaScript</span>
        <span class="trending-tag">#PHP</span>
        <span class="trending-tag">#404</span>
        <span class="trending-tag">#Debugging</span>
        <span class="trending-tag">#SQL</span>
        <span class="trending-tag">#API</span>
      </div>
    </div>

    <div class="text-center mt-3">
      <small class="text-muted">
        <i class="bi bi-shield-check"></i> Community Driven
      </small>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
  // Like button AJAX
  $(".like-btn").click(function(){
    let photoId = $(this).data("id");
    let btn = $(this);
    let icon = btn.find("i");
    let countSpan = $("#like-count-" + photoId);

    $.post("like.php", { photo_id: photoId }, function(data){
      if(data.success){
        countSpan.text(data.likes);
        if(icon.hasClass("bi-heart")){
          icon.removeClass("bi-heart").addClass("bi-heart-fill");
          btn.css("color", "#dc3545");
        } else {
          icon.removeClass("bi-heart-fill").addClass("bi-heart");
          btn.css("color", "");
        }
      }
    }, "json");
  });

  // Comment form AJAX
  $(".comment-form").submit(function(e){
    e.preventDefault();
    let form = $(this);
    let photoId = form.data("id");
    let comment = form.find("input[name='comment']").val();

    $.post("comment.php", { photo_id: photoId, comment: comment }, function(data){
      if(data.success){
        $("#comment-list-" + photoId).prepend(
          "<div class='comment-item'><strong>" + data.user + ":</strong> " + data.comment + "</div>"
        );
        $("#comment-count-" + photoId).text(data.comment_count);
        form.find("input[name='comment']").val("");
        $("#comment-list-" + photoId + " .text-muted").remove();
      } else {
        alert("Error: " + data.error);
      }
    }, "json").fail(function(xhr){
      console.log("AJAX Error:", xhr.responseText);
    });
  });

  // Share button handler
  $(".share-btn").click(function(){
    let url = $(this).data("url");
    if (navigator.share) {
      navigator.share({
        title: "Check this error on irrors!",
        text: "Found an interesting error 👀",
        url: url
      }).catch(err => console.log("Share cancelled:", err));
    } else {
      navigator.clipboard.writeText(url).then(() => {
        alert("✅ Link copied to clipboard!");
      }).catch(err => {
        alert("❌ Failed to copy link");
      });
    }
  });

  // Animated error messages rotation
  let errors = [
    { icon: "bi-exclamation-triangle-fill", code: "500", msg: "Internal Server Error", status: "critical" },
    { icon: "bi-shield-exclamation", code: "403", msg: "Access Forbidden", status: "warning" },
    { icon: "bi-clock-history", code: "408", msg: "Request Timeout", status: "checking" },
    { icon: "bi-database-down", code: "503", msg: "Service Unavailable", status: "retrying" },
    { icon: "bi-code-slash", code: "Syntax", msg: "Unexpected token", status: "debugging" }
  ];
  
  let errorIndex = 0;
  setInterval(function() {
    let error = errors[errorIndex % errors.length];
    let container = $("#errorAnimationContainer");
    let newError = $("<div class='error-message' style='display:none;'><i class='bi " + error.icon + "'></i> <strong>" + error.code + "</strong> - " + error.msg + "<div class='error-code'>" + error.status + "...</div></div>");
    container.prepend(newError);
    newError.slideDown(300);
    if(container.children().length > 4) {
      container.children().last().slideUp(300, function() { $(this).remove(); });
    }
    errorIndex++;
  }, 4000);
});
</script>

</body>
</html>