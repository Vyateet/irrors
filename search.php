<?php
session_start();
include 'config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

// Fetch search results
$photos = [];
$users = [];
$photo_count = 0;
$user_count = 0;

if (!empty($query)) {
    // Search photos
    $photo_stmt = $conn->prepare("SELECT p.id, p.file_path, p.caption, p.created_at, u.id as user_id, u.name 
                                  FROM photos p
                                  JOIN users u ON p.user_id = u.id
                                  WHERE p.caption LIKE ? OR u.name LIKE ?
                                  ORDER BY p.created_at DESC");
    $like = "%$query%";
    $photo_stmt->bind_param("ss", $like, $like);
    $photo_stmt->execute();
    $photo_result = $photo_stmt->get_result();
    $photos = $photo_result->fetch_all(MYSQLI_ASSOC);
    $photo_count = count($photos);
    
    // Search users
    $user_stmt = $conn->prepare("SELECT id, name, email, created_at 
                                  FROM users 
                                  WHERE name LIKE ? OR email LIKE ?
                                  LIMIT 10");
    $user_stmt->bind_param("ss", $like, $like);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $users = $user_result->fetch_all(MYSQLI_ASSOC);
    $user_count = count($users);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>Search - irrors</title>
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
      min-height: 100vh;
    }

    /* Search Container */
    .search-container {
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

    /* CENTER CONTENT */
    .center-content {
      flex: 1;
      margin-left: 260px;
      max-width: calc(100% - 540px);
      padding: 30px 20px 20px 20px;
    }

    /* RIGHT SIDEBAR - Trends */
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

    /* Search Header */
    .search-header {
      background: white;
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 24px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .search-input-group {
      display: flex;
      gap: 12px;
      align-items: center;
    }

    .search-input-wrapper {
      flex: 1;
      position: relative;
    }

    .search-input-wrapper i {
      position: absolute;
      left: 16px;
      top: 50%;
      transform: translateY(-50%);
      color: #8e8e8e;
    }

    .search-input-custom {
      width: 100%;
      padding: 12px 16px 12px 45px;
      border: 1px solid #dbdbdb;
      border-radius: 30px;
      font-size: 0.95rem;
      transition: all 0.2s;
      outline: none;
    }

    .search-input-custom:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 2px rgba(13,110,253,0.1);
    }

    /* Section Tabs */
    .section-tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 24px;
      border-bottom: 1px solid #dbdbdb;
    }

    .tab-btn {
      background: none;
      border: none;
      padding: 12px 24px;
      font-weight: 600;
      color: #8e8e8e;
      transition: all 0.2s;
      position: relative;
      cursor: pointer;
    }

    .tab-btn.active {
      color: #0d6efd;
    }

    .tab-btn.active::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 0;
      right: 0;
      height: 2px;
      background: #0d6efd;
    }

    .tab-btn:hover {
      color: #262626;
    }

    /* Results Count */
    .results-count {
      font-size: 0.85rem;
      color: #8e8e8e;
      margin-bottom: 20px;
    }

    /* User Card */
    .user-card {
      background: white;
      border-radius: 16px;
      padding: 16px;
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 16px;
      transition: transform 0.2s, box-shadow 0.2s;
      text-decoration: none;
      color: inherit;
      border: 1px solid #efefef;
    }

    .user-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      border-color: #0d6efd;
    }

    .user-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.5rem;
    }

    .user-info {
      flex: 1;
    }

    .user-name {
      font-weight: 600;
      color: #262626;
      margin-bottom: 4px;
    }

    .user-email {
      font-size: 0.75rem;
      color: #8e8e8e;
    }

    /* Photo Grid */
    .photo-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 20px;
    }

    .photo-card {
      background: white;
      border-radius: 16px;
      overflow: hidden;
      transition: transform 0.2s, box-shadow 0.2s;
      box-shadow: 0 1px 3px rgba(0,0,0,0.05);
      text-decoration: none;
      color: inherit;
      display: block;
    }

    .photo-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .photo-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .photo-info {
      padding: 12px;
    }

    .photo-user {
      font-weight: 600;
      font-size: 0.85rem;
      color: #262626;
      margin-bottom: 4px;
    }

    .photo-caption {
      font-size: 0.8rem;
      color: #8e8e8e;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      background: white;
      border-radius: 16px;
    }

    .empty-state i {
      font-size: 4rem;
      color: #cbd5e1;
      margin-bottom: 16px;
    }

    .empty-state h4 {
      font-size: 1.2rem;
      color: #262626;
      margin-bottom: 8px;
    }

    .empty-state p {
      color: #8e8e8e;
    }

    /* Trends Card */
    .trends-card {
      background: #f8f9fa;
      border-radius: 16px;
      padding: 16px;
      margin-bottom: 16px;
    }

    .trends-card h4 {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 16px;
    }

    .trend-item {
      padding: 10px 0;
      border-bottom: 1px solid #e9ecef;
    }

    .trend-item:last-child {
      border-bottom: none;
    }

    .trend-rank {
      font-size: 0.7rem;
      color: #0d6efd;
      font-weight: 600;
    }

    .trend-term {
      font-weight: 500;
      color: #262626;
    }

    .trend-count {
      font-size: 0.7rem;
      color: #8e8e8e;
    }

    /* Responsive */
    @media (max-width: 1100px) {
      .left-sidebar {
        width: 80px;
      }
      .sidebar-logo {
        padding: 16px;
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
      .center-content {
        margin-left: 80px;
        max-width: calc(100% - 360px);
      }
    }

    @media (max-width: 900px) {
      .right-sidebar {
        display: none;
      }
      .center-content {
        margin-left: 80px;
        max-width: calc(100% - 80px);
      }
    }

    @media (max-width: 600px) {
      .left-sidebar {
        display: none;
      }
      .center-content {
        margin-left: 0;
        max-width: 100%;
        padding: 12px;
      }
      .photo-grid {
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 12px;
      }
    }
  </style>
</head>
<body>

<div class="search-container">
  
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
      <a href="explore.php" class="nav-item">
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
      <a href="search.php" class="nav-item active">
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

  <!-- CENTER CONTENT - Search Results -->
  <div class="center-content">
    <!-- Search Header -->
    <div class="search-header">
      <form class="search-input-group" action="search.php" method="GET">
        <div class="search-input-wrapper">
          <i class="bi bi-search"></i>
          <input 
            type="text" 
            name="q" 
            class="search-input-custom" 
            value="<?php echo htmlspecialchars($query); ?>" 
            placeholder="Search photos, users, errors..."
            required
          />
        </div>
        <button type="submit" class="btn btn-primary rounded-pill px-4">Search</button>
      </form>
    </div>

    <?php if (!empty($query)): ?>
      <?php if ($photo_count > 0 || $user_count > 0): ?>
        
        <!-- Results Count -->
        <div class="results-count">
          <i class="bi bi-info-circle-fill me-1"></i>
          Found <?php echo $photo_count + $user_count; ?> results for "<strong><?php echo htmlspecialchars($query); ?></strong>"
        </div>

        <!-- Section Tabs -->
        <div class="section-tabs">
          <button class="tab-btn active" data-tab="photos">
            <i class="bi bi-images me-1"></i> Photos (<?php echo $photo_count; ?>)
          </button>
          <button class="tab-btn" data-tab="users">
            <i class="bi bi-people-fill me-1"></i> Users (<?php echo $user_count; ?>)
          </button>
        </div>

        <!-- Photos Section -->
        <div id="photos-tab" class="tab-content">
          <?php if ($photo_count > 0): ?>
            <div class="photo-grid">
              <?php foreach ($photos as $photo): ?>
                <a href="explore.php#photo-<?php echo $photo['id']; ?>" class="photo-card">
                  <img src="<?php echo htmlspecialchars($photo['file_path']); ?>" alt="Photo">
                  <div class="photo-info">
                    <div class="photo-user">
                      <i class="bi bi-person-circle me-1"></i>
                      <?php echo htmlspecialchars($photo['name']); ?>
                    </div>
                    <div class="photo-caption">
                      <?php echo htmlspecialchars(substr($photo['caption'], 0, 60)); ?>
                      <?php echo strlen($photo['caption']) > 60 ? '...' : ''; ?>
                    </div>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="empty-state">
              <i class="bi bi-images"></i>
              <h4>No photos found</h4>
              <p>Try searching for something else</p>
            </div>
          <?php endif; ?>
        </div>

        <!-- Users Section -->
        <div id="users-tab" class="tab-content" style="display: none;">
          <?php if ($user_count > 0): ?>
            <?php foreach ($users as $user): ?>
              <a href="profile.php?user=<?php echo $user['id']; ?>" class="user-card">
                <div class="user-avatar">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div class="user-info">
                  <div class="user-name"><?php echo htmlspecialchars($user['name']); ?></div>
                  <div class="user-email"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
              </a>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="empty-state">
              <i class="bi bi-people"></i>
              <h4>No users found</h4>
              <p>Try a different search term</p>
            </div>
          <?php endif; ?>
        </div>

      <?php else: ?>
        <!-- No Results -->
        <div class="empty-state">
          <i class="bi bi-search-heart"></i>
          <h4>No results found</h4>
          <p>We couldn't find anything matching "<strong><?php echo htmlspecialchars($query); ?></strong>"</p>
          <p class="text-muted mt-2">Try different keywords or browse the explore page</p>
          <a href="explore.php" class="btn btn-outline-primary rounded-pill mt-3">
            <i class="bi bi-compass-fill me-1"></i> 
          </a>
        </div>
      <?php endif; ?>
      
    <?php else: ?>
      <!-- Empty Search State -->
      <div class="empty-state">
        <i class="bi bi-search"></i>
        <h4>Search for something</h4>
        <p>Find photos, users, and errors in the irrors community</p>
        <div class="mt-3">
          <span class="badge bg-light text-dark me-2 p-2">#JavaScript</span>
          <span class="badge bg-light text-dark me-2 p-2">#404Error</span>
          <span class="badge bg-light text-dark me-2 p-2">#Debugging</span>
          <span class="badge bg-light text-dark p-2">#PHP</span>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- RIGHT SIDEBAR - Trending & Suggestions -->
  <div class="right-sidebar">
    <div class="trends-card">
      <h4><i class="bi bi-graph-up me-2"></i> Trending Searches</h4>
      <div class="trend-item">
        <div class="trend-rank">#1 Trending</div>
        <div class="trend-term">JavaScript Error</div>
        <div class="trend-count">42 posts</div>
      </div>
      <div class="trend-item">
        <div class="trend-rank">#2 Trending</div>
        <div class="trend-term">404 Not Found</div>
        <div class="trend-count">38 posts</div>
      </div>
      <div class="trend-item">
        <div class="trend-rank">#3 Trending</div>
        <div class="trend-term">SQL Syntax</div>
        <div class="trend-count">25 posts</div>
      </div>
      <div class="trend-item">
        <div class="trend-rank">#4 Trending</div>
        <div class="trend-term">API Timeout</div>
        <div class="trend-count">18 posts</div>
      </div>
    </div>

    <div class="trends-card">
      <h4><i class="bi bi-lightbulb-fill me-2"></i> Did You Know?</h4>
      <p class="small text-muted mb-0">
        Over 10,000 errors have been shared and solved by the irrors community. 
        Every error you share helps someone else debug faster!
      </p>
    </div>

    <div class="trends-card">
      <h4><i class="bi bi-hash me-2"></i> Popular Tags</h4>
      <div>
        <span class="badge bg-light text-dark m-1 p-2">#JavaScript</span>
        <span class="badge bg-light text-dark m-1 p-2">#Python</span>
        <span class="badge bg-light text-dark m-1 p-2">#React</span>
        <span class="badge bg-light text-dark m-1 p-2">#NodeJS</span>
        <span class="badge bg-light text-dark m-1 p-2">#Database</span>
        <span class="badge bg-light text-dark m-1 p-2">#API</span>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Tab switching functionality
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      // Remove active class from all tabs
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      
      // Hide all tab contents
      document.querySelectorAll('.tab-content').forEach(content => {
        content.style.display = 'none';
      });
      
      // Show selected tab content
      const tabName = btn.dataset.tab;
      document.getElementById(`${tabName}-tab`).style.display = 'block';
    });
  });
</script>

</body>
</html>