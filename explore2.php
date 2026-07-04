<?php
session_start();
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Explore - irrors</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
    
    background-image: linear-gradient(120deg, #a1c4fd 0%, #c2e9fb 100%);
    }
    html, body {
      height: 100%;
      margin: 0;
    }
    body {
      display: flex;
      flex-direction: column;
    }
    main {
      flex: 1;
    }
    .card{
  background-image: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
      <a href="index.php">
        <img src="logo/logo.png" alt="irrors logo" style="height: 40px; margin-right: 10px;" />
      </a>
      <a class="navbar-brand" href="index.php">irrors <sup>βeta</sup></a>
<div class="ms-auto">
<form class="d-flex" action="search.php" method="GET">
  <input class="form-control me-2" type="search" name="q" placeholder="Search photos or users..." required>
  <button class="btn btn-outline-light" type="submit">⌕</button>
</form>

</div>
      <div class="ms-auto">
        <a href="upload.php" class="btn btn-outline-light">Upload</a>
      </div>
    </div>
  </nav>

  <!-- Gallery Section -->
  <main>
    <section class="container-fluid my-5" style="padding-top: 10px">
      <h2 class="text-center mb-5">Explore</h2>
      <div class="row g-4">

        <?php
$photos = $conn->query("
  SELECT p.id, p.user_id, p.file_path, p.caption, u.name,
    (SELECT COUNT(*) FROM likes l WHERE l.photo_id = p.id) as like_count,
    (SELECT COUNT(*) FROM comments c WHERE c.photo_id = p.id) as comment_count
  FROM photos p
  JOIN users u ON p.user_id = u.id
  ORDER BY p.created_at DESC
");

if ($photos && $photos->num_rows > 0):
  while ($photo = $photos->fetch_assoc()):
?>
  <div class="col-md-4"id="photo-<?php echo $photo['id']; ?>">
    <div class="card shadow">
      <img src="<?php echo $photo['file_path']; ?>" class="card-img-top" alt="photo">
      <div class="card-body">
        <p><strong><?php echo $photo['name']; ?>:</strong> <?php echo $photo['caption']; ?></p>

        <!-- Like Button -->
        <button class="btn btn-sm btn-outline-danger like-btn" data-id="<?php echo $photo['id']; ?>">
          ❤️ <span id="like-count-<?php echo $photo['id']; ?>"><?php echo $photo['like_count']; ?></span>
        </button>

        <!-- Comment Button -->
        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#comments-<?php echo $photo['id']; ?>">
          🗣  (<span id="comment-count-<?php echo $photo['id']; ?>"><?php echo $photo['comment_count']; ?></span>)
        </button>
        <!-- Share Button -->
<button class="btn btn-sm btn-outline-secondary share-btn" 
        data-id="<?php echo $photo['id']; ?>" 
        data-url="http://irrors.gt.tc/explore.php#photo-<?php echo $photo['id']; ?>">
  ㅤ➦
</button>


        <!-- Delete Button -->
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $photo['user_id']): ?>
          <form action="delete_photo.php" method="POST" style="display:inline;">
            <input type="hidden" name="photo_id" value="<?php echo $photo['id']; ?>">
            <button type="submit" class="btn btn-sm btn-light"
              onclick="return confirm('Delete this photo?');">
             ❌
            </button>
          </form>
        <?php endif; ?>

        <!-- Comment Section -->
        <div class="collapse mt-3" id="comments-<?php echo $photo['id']; ?>">
          <form class="comment-form d-flex mb-2" data-id="<?php echo $photo['id']; ?>">
            <input type="text" name="comment" class="form-control me-2" placeholder="Write a comment..." required>
            <button type="submit" class="btn btn-sm btn-success">Post</button>
          </form>

          <div id="comment-list-<?php echo $photo['id']; ?>">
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
              <p><strong><?php echo $c['name']; ?>:</strong> <?php echo $c['comment']; ?></p>
            <?php endwhile; else: ?>
              <p class="text-muted">No comments yet.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php
  endwhile;
else:
  echo "<p class='text-center'>No photos found.</p>";
endif;
?>

      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-dark text-light text-center p-4 mt-5">
    <div class="container">
      <p class="mb-2">&copy; 2025 irrors | Built with ❤️ by AD Singh</p>
      <div>
        <a href="index.php" class="text-light mx-2 text-decoration-none">Home</a> |
        <a href="upload.php" class="text-light mx-2 text-decoration-none">Upload</a> |
        <a href="explore.php" class="text-light mx-2 text-decoration-none">Explore</a>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){

  // Share button handler
  $(".share-btn").click(function(){
    let url = $(this).data("url");

    if (navigator.share) {
      // Mobile native share
      navigator.share({
        title: "Check this photo on irrors!",
        text: "Found an interesting photo 👀",
        url: url
      }).catch(err => console.log("Share cancelled:", err));
    } else {
      // Desktop fallback → copy link
      navigator.clipboard.writeText(url).then(() => {
        alert("✅ Link copied to clipboard!");
      }).catch(err => {
        alert("❌ Failed to copy link: " + err);
      });
    }
  });

});

$(document).ready(function(){

  // Like button AJAX (already working for you)
  $(".like-btn").click(function(){
    let photoId = $(this).data("id");
    let btn = $(this);

    $.post("like.php", { photo_id: photoId }, function(data){
      if(data.success){
        $("#like-count-" + photoId).text(data.likes);

        // Toggle button color
        btn.toggleClass("btn-outline-danger btn-danger");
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
        // Always add comment to list (even if collapsed)
        $("#comment-list-" + photoId).prepend(
          "<p><strong>" + data.user + ":</strong> " + data.comment + "</p>"
        );

        // Update comment count
        $("#comment-count-" + photoId).text(data.comment_count);

        // Clear input
        form.find("input[name='comment']").val("");

        // If "No comments yet." text exists, remove it
        $("#comment-list-" + photoId + " .text-muted").remove();
      } else {
        alert("Error: " + data.error);
      }
    }, "json").fail(function(xhr, status, error){
      console.log("AJAX Error:", error, xhr.responseText);
    });
  });

});
</script>

</body>
</html>
