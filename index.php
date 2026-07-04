<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>irrors • share errors to the world</title>

  <!-- Bootstrap 5 CSS + Icons + Google Fonts (clean, modern UI) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet" />
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #fafafa;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* modern gradient navbar (glassmorphism style) */
    .navbar-modern {
      background: rgba(0, 0, 0, 0.77);
      backdrop-filter: blur(3px);
      box-shadow: 0 2px 12px rgba(0,0,0,0.08);
      padding: 0.75rem 1.5rem;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.7rem;
      letter-spacing: -0.5px;
      background: linear-gradient(135deg, #FFFFFF, #D6E4FF);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent !important;
    }

    .navbar-brand sup {
      font-size: 0.7rem;
      background: none;
      -webkit-background-clip: unset;
      background-clip: unset;
      color: #aaa;
    }

    /* secondary nav — clean minimal */
    .secondary-nav {
      background: #ffffff;
      border-bottom: 1px solid #eaeef2;
      padding: 0.6rem 0;
      position: sticky;
      top: 70px;
      z-index: 990;
      backdrop-filter: blur(4px);
      background-color: rgba(255,255,255,0.96);
    }

    .category-link {
      font-weight: 500;
      color: #2c3e50;
      transition: all 0.2s ease;
      font-size: 0.9rem;
      padding: 0.25rem 0.75rem;
      border-radius: 40px;
    }

    .category-link:hover {
      color: #0d6efd;
      background: #eef2ff;
      transform: translateY(-1px);
    }

    .dropdown-toggle-custom {
      font-weight: 500;
      color: #2c3e50;
    }

    /* Hero section: modern sleek */
    .hero-modern {
      padding: 3rem 1rem 2rem 1rem;
      text-align: center;
      background: linear-gradient(145deg, #fef9f0 0%, #ffffff 100%);
      border-radius: 0 0 2rem 2rem;
      margin-bottom: 1.5rem;
    }

    .hero-modern h1 {
      font-weight: 800;
      background: linear-gradient(120deg, #1f2b3c, #2c4c7c);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      font-size: 2.8rem;
    }

    /* carousel modern – rounded big */
    .carousel-modern {
      border-radius: 28px;
      overflow: hidden;
      box-shadow: 0 20px 35px -12px rgba(0,0,0,0.2);
      max-width: 1000px;
      margin: 0 auto;
    }

    .carousel-modern .carousel-item img {
      max-height: 380px;
      object-fit: cover;
      width: 100%;
    }

    /* about cards = instagram-like tiles */
    .card-social {
      border: none;
      border-radius: 28px;
      background: white;
      transition: all 0.25s ease-in-out;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.02), 0 2px 6px rgba(0, 0, 0, 0.05);
      height: 100%;
    }

    .card-social:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.12);
    }

    .btn-round {
      border-radius: 40px;
      padding: 10px 22px;
      font-weight: 600;
      transition: all 0.2s;
    }

    .btn-primary-gradient {
      background: linear-gradient(105deg, #0d6efd, #0b5ed7);
      border: none;
      box-shadow: 0 4px 8px rgba(13,110,253,0.2);
    }

    .btn-primary-gradient:hover {
      transform: scale(0.98);
      background: linear-gradient(105deg, #0b5ed7, #0950b3);
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .btn-outline-modern {
      border: 1.5px solid #2c3e50;
      color: #2c3e50;
      border-radius: 40px;
      font-weight: 500;
    }

    .btn-outline-modern:hover {
      background: #2c3e50;
      color: white;
      transform: translateY(-2px);
    }



    /* profile button avatar style */
    .avatar-btn {
      background: rgba(255,255,255,0.15);
      padding: 6px 16px;
      border-radius: 40px;
      font-weight: 500;
      transition: 0.2s;
    }

    .avatar-btn:hover {
      background: #0d6efd;
      color: white;
    }

    /* responsive spacing */
    @media (max-width: 768px) {
      .hero-modern h1 {
        font-size: 1.9rem;
      }
      .secondary-nav .container-fluid {
        flex-wrap: nowrap;
        overflow-x: auto;
        justify-content: flex-start;
        gap: 8px;
        padding-bottom: 4px;
      }
      .category-link {
        white-space: nowrap;
      }
    }
  </style>
</head>
<body>

<!-- php session_start();  -->
<!-- 
  =======================================================
  IMPORTANT: All PHP logic remains untouched.
  Only UI/UX styling, layout, and visual components have been 
  upgraded to a modern, Instagram-like social media feel.
  No backend logic changed — session, includes, links, IDs preserved.
  =======================================================
-->

<!-- ========== MODERN NAVBAR (glass) ========== -->
<nav class="navbar navbar-expand-lg navbar-modern fixed-top">
  <div class="container-fluid px-3 px-md-4">
    <!-- logo + brand -->
    <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
      <img src="logo/logo.png" alt="irrors" style="height: 38px; border-radius: 12px;">
      <span>irrors <sup style="font-size:0.7rem;">βeta</sup></span>
    </a>

    <div class="ms-auto d-flex gap-2">
      <?php if (isset($_SESSION['user_id'])): ?>
        <!-- Logged in: elegant profile pill -->
        <a href="profile.php" class="btn avatar-btn text-light d-flex align-items-center gap-1">
          <i class="bi bi-person-circle fs-6"></i> 
          <?php echo htmlspecialchars($_SESSION['name']); ?>
        </a>
        <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i></a>
      <?php else: ?>
        <!-- Guest: clean buttons -->
        <a href="login.php" class="btn btn-outline-light rounded-pill px-3 me-1">Login</a>
        <a href="signup.php" class="btn btn-warning rounded-pill px-3 fw-semibold">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- ========== SECONDARY NAV (sticky, modern categories) ========== -->
<div class="secondary-nav">
  <div class="container-fluid d-flex justify-content-center flex-wrap align-items-center gap-1 gap-md-3">
    <a href="blogs.php" class="category-link text-decoration-none"><i class="bi bi-journal-bookmark-fill me-1"></i>Blogs</a>
    <a href="news.php" class="category-link text-decoration-none"><i class="bi bi-newspaper me-1"></i>News</a>
    <a href="articles.php" class="category-link text-decoration-none"><i class="bi bi-pencil-square me-1"></i>Articles</a>
    <a href="finance.php" class="category-link text-decoration-none"><i class="bi bi-graph-up me-1"></i>Finance</a>
    <a href="tech.php" class="category-link text-decoration-none"><i class="bi bi-cpu me-1"></i>Tech</a>

    <div class="dropdown">
      <a class="dropdown-toggle-custom text-decoration-none fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-grid-3x3-gap-fill me-1"></i>More
      </a>
      <ul class="dropdown-menu border-0 shadow-sm rounded-4 mt-2">
        <li><a class="dropdown-item rounded-3" href="education.php"><i class="bi bi-book me-2"></i>Education</a></li>
        <li><a class="dropdown-item rounded-3" href="health.php"><i class="bi bi-heart-pulse me-2"></i>Health</a></li>
        <li><a class="dropdown-item rounded-3" href="entertainment.php"><i class="bi bi-camera-reels me-2"></i>Entertainment</a></li>
        <li><a class="dropdown-item rounded-3" href="sports.php"><i class="bi bi-trophy me-2"></i>Sports</a></li>
        <li><a class="dropdown-item rounded-3" href="lifestyle.php"><i class="bi bi-flower1 me-2"></i>Lifestyle</a></li>
        <li><a class="dropdown-item rounded-3" href="travel.php"><i class="bi bi-airplane me-2"></i>Travel</a></li>   
      </ul>
    </div>
  </div>
</div>

<main style="flex:1;">
  <!-- Hero section instagram-style vibe -->
  <div class="hero-modern">
    <div class="container">
      <div class="d-flex flex-column align-items-center">
        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mt-5 mb-3 fw-semibold">
          <i class="bi bi-bug-fill me-1"></i> error-driven community
        </span>
        <h1 class="display-4 fw-bold mb-3">Share Your errors with the World</h1>
        <p class="lead text-secondary col-lg-7 mx-auto">Upload, explore, and learn from errors shared globally. Every mistake is a lesson — let’s turn bugs into brilliance.</p>
        <div class="d-flex flex-wrap gap-3 justify-content-center mt-2">
          <a href="upload.php" class="btn btn-primary-gradient btn-round px-4 py-2">
            <i class="bi bi-cloud-upload-fill me-2"></i>Upload Photo
          </a>
          <a href="explore.php" class="btn btn-outline-modern px-4 py-2">
            <i class="bi bi-compass-fill me-2"></i>Explore
          </a>
        </div>
        <p class="mt-4 text-muted small"><i class="bi bi-people-fill me-1"></i> Join our community of 10k+ developers & creators</p>
      </div>
    </div>
  </div>

  <!-- CAROUSEL — eye catching "Errors in Action" with modern styling -->
  <div class="container my-5">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
      <h2 class="fw-bold"><i class="bi bi-images me-2 text-primary"></i>Errors in action</h2>
      <span class="badge bg-light text-dark rounded-pill px-3 py-2">🔥 trending errors</span>
    </div>
    <div class="carousel-modern">
      <div id="errorCarousel" class="carousel slide carousel-fade shadow-lg" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner rounded-4">
          <div class="carousel-item active">
            <img src="images/error1.png" class="d-block w-100" alt="Error 1">
          </div>
          <div class="carousel-item">
            <img src="images/error2.png" class="d-block w-100" alt="Error 2">
          </div>
          <div class="carousel-item">
            <img src="https://miro.medium.com/1*RErXkfB8Ai_1Z3RkurzXQQ.png" class="d-block w-100" alt="JavaScript error">
          </div>
          <div class="carousel-item">
            <img src="https://miro.medium.com/0*NkCvCgYYTq90FvCk" class="d-block w-100" alt="crash screen">
          </div>
          <div class="carousel-item">
            <img src="https://miro.medium.com/0*NJYebazf5Ol8ODSi" class="d-block w-100" alt="bug report">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#errorCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon bg-dark bg-opacity-25 rounded-circle p-3"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#errorCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon bg-dark bg-opacity-25 rounded-circle p-3"></span>
        </button>
      </div>
    </div>
  </div>

  <!-- About Section: redesigned as social media value cards (instagram style feature tiles) -->
  <div class="container my-5">
    <div class="text-center mb-5">
      <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-2">why irrors?</span>
      <h2 class="mt-3 fw-bold">Where every error tells a story</h2>
      <p class="text-secondary w-75 mx-auto">Connect, grow, and turn mistakes into masterpieces</p>
    </div>
    <div class="row g-4">
      <!-- card 1: share -->
      <div class="col-md-4">
        <div class="card-social card p-4 h-100">
          <div class="mb-3">
            <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3">
              <i class="bi bi-cloud-arrow-up fs-2 text-primary"></i>
            </div>
          </div>
          <h5 class="fw-bold"><i class="bi bi-camera me-2"></i> Share Your errors</h5>
          <p class="text-secondary">Upload and share your moments with the community. At irrors, mistakes are stepping stones to growth. Reflect, express, and inspire others with your journey.</p>
          <div class="mt-auto pt-3">
            <a href="upload.php" class="btn btn-primary-gradient rounded-pill w-100">Share now <i class="bi bi-arrow-right-short"></i></a>
          </div>
        </div>
      </div>
      <!-- card 2: explore -->
      <div class="col-md-4">
        <div class="card-social card p-4 h-100">
          <div class="mb-3">
            <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3">
              <i class="bi bi-globe2 fs-2 text-success"></i>
            </div>
          </div>
          <h5 class="fw-bold"><i class="bi bi-map me-2"></i> Explore & Discover</h5>
          <p class="text-secondary">Browse creative errors from people worldwide. Discover new perspectives, ideas, and stories that inspire. Every click reveals a meaningful, fresh image.</p>
          <div class="mt-auto pt-3">
            <a href="explore.php" class="btn btn-outline-modern rounded-pill w-100">Explore now <i class="bi bi-search"></i></a>
          </div>
        </div>
      </div>
      <!-- card 3: connect -->
      <div class="col-md-4">
        <div class="card-social card p-4 h-100">
          <div class="mb-3">
            <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3">
              <i class="bi bi-chat-dots-fill fs-2 text-warning"></i>
            </div>
          </div>
          <h5 class="fw-bold"><i class="bi bi-people me-2"></i> Connect with Others</h5>
          <p class="text-secondary">Like, comment, share, and build your community. Every interaction is a chance to learn, grow, and bond with creators beyond the screen.</p>
          <div class="mt-auto pt-3">
            <a href="upload.php" class="btn btn-primary-gradient rounded-pill w-100">Upload Photo <i class="bi bi-image-fill"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- subtle call to action banner (instagram style) -->
  <div class="container my-5">
    <div class="bg-white rounded-4 shadow-sm p-4 p-md-5 d-flex flex-column flex-md-row justify-content-between align-items-center border">
      <div class="mb-3 mb-md-0">
        <h4 class="fw-bold"><i class="bi bi-stars text-warning me-2"></i> Ready to share your first error?</h4>
        <p class="text-secondary mb-0">Join thousands of developers turning bugs into brilliant stories.</p>
      </div>
      <a href="signup.php" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold">Get started <i class="bi bi-arrow-right-circle-fill ms-1"></i></a>
    </div>
  </div>
</main>

<!-- FOOTER modern clean with social touch -->
<?php include 'footer.php' ?>
<!-- Bootstrap JS (unchanged) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- additional tiny interactive micro-tooltips (no logic change, just ux) -->
<script>
  // just to make dropdowns more responsive and carousel auto-play remains
  document.addEventListener('DOMContentLoaded', function() {
    // enable any extra bootstrap tooltips if needed — but purely optional for ux
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
</script>

</body>
</html>