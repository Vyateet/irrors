<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog Website</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    
body{
  background-color: rgb(232, 225, 225);
  margin: 0;
}

/* ---------- NAVBAR ---------- */
.navbar{
  display: flex;
  align-items: center;
  padding: 12px 20px;
  background-color: rgb(232, 225, 225);
  flex-wrap: wrap; /* ⭐ important for mobile */
}

.logo{
  font-size: 22px;
  font-weight: bold;
}

.nav-links{
  list-style: none;
  display: flex;
  margin-left: auto;
  gap: 18px;
  padding: 0;
}

.nav-links a{
  text-decoration: none;
  color: #333;
  font-size: 16px;
}

.nav-links a:hover{
  color: #000;
}

/* ---------- HERO IMAGE ---------- */
.hero{
  width: 100%;
  background: #f5b800;
}

.hero img{
  width: 100%;
  height: 350px;   /* 🔥 FULL IMAGE SHOW */
  display: block;
  object-fit: cover;
}


/* Desktop */
@media (min-width: 992px){
  .hero-wrapper{
    height: 350px;
  }
}


/* ---------- CARDS ---------- */
.card{
  height: 100%;
  border-radius: 12px;
  overflow: hidden;
}

.card-img-top{
  height: 160px;
  object-fit: contain; /* 🔥 no cut on mobile */
  background: #fff;
}


.card-body{
  text-align: center;
}


@media (max-width: 576px){
  body{
    font-size: 14px;
  }

  .container{
    padding-left: 12px;
    padding-right: 12px;
  }
}


 @media (max-width: 576px){
  .card-img-top{
    height: 160px;
  }

  .card-text{
    font-size: 14px;
  }
} 


</style>


</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-light px-3">
  <a class="navbar-brand fw-bold" href="#">BLOGS</a>

  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="menu">
    <ul class="navbar-nav ms-auto gap-2">
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="#">News</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Articles</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Finance</a></li>
      <li class="nav-item"><a class="nav-link" href="#">Tech</a></li>
    </ul>
  </div>
</nav>



<!-- Hero Image -->
    
      <div class="hero">
  <img src="https://dinahosting.com/blog/upload/2021/03/error-404.jpg" alt="404 error">
</div>




<!-- Intro Section -->
<div class="container my-4 text-center text-md-start">
    <h2 class="">Learn From Errors, Build With Confidence</h2>
    <p class="text-muted mt-3">
     Every bug has a reason.
    Every error has a solution.
    This blog documents real development problems,
    debugging experiences, and solutions that help you become a better developer.

    </p>
    <hr>
    <h4>Errors Make You Better</h4>
    <p class="text-muted mt-3">
    Errors are not failures.
    They are steps toward success.
    Here, you'll find common coding mistakes, 
    easy fixes, and practical tips to improve your 
    skills every day.

    </p>
    <hr>

    <h4>Mistakes Are Part of Growth</h4>
    <p class="text-muted mt-3">
    Every error teaches something new.
    In web development and life, mistakes help us learn faster,
     think better, and grow stronger.
    This blog shares real coding errors, their 
    solutions, and lessons learned while building projects.

    </p>
    <hr>
</div>

<!-- Latest Blog Posts -->

    <div class="container-fluid px-3 mb-5">
  <h5 class="fw-bold mb-4 text-center">LATEST ERRORS POSTS</h5>

  <div class="row g-4">

    <!-- Card 1 -->
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <img src="https://img.freepik.com/premium-vector/modern-technology-problem-online-payment-error-tiny-character-hold-credit-bank-card-flat-vector_121223-2288.jpg" class="card-img-top">
        <div class="card-body">
          <p class="card-text text-muted">Modern technology online payment error illustration</p>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <img src="https://i.pinimg.com/736x/ce/58/3d/ce583d71cb1221516690591335b38876.jpg" class="card-img-top">
        <div class="card-body">
          <p class="card-text text-muted">Web system popup error warning illustration</p>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <img src="https://png.pngtree.com/element_our/20190524/ourmid/pngtree-office-worker-clock-flat-vector-illustration-elements-image_1093615.jpg" class="card-img-top">
        <div class="card-body">
          <p class="card-text text-muted">Office worker clock flat illustration</p>
        </div>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <img src="https://png.pngtree.com/png-clipart/20210411/original/pngtree-if-you-fail-to-plan-fail%E2%80%9D-png-image_6208148.png" class="card-img-top">
        <div class="card-body">
          <p class="card-text text-muted">Success comes from planning and learning</p>
        </div>
      </div>
    </div>

    <!-- Card 5 -->
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <img src="https://gavaweb.com/wp-content/uploads/2024/11/Blog-1-1.png" class="card-img-top">
        <div class="card-body">
          <p class="card-text text-muted">Web development planning and UX process</p>
        </div>
      </div>
    </div>

    <!-- Card 6 -->
    <div class="col-12 col-sm-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <img src="https://w7.pngwing.com/pngs/227/941/png-transparent-breakfree-chain-freedom-mistake-lockdown-prison-power-hands-revolution-thumbnail.png" class="card-img-top">
        <div class="card-body">
          <p class="card-text text-muted">Breaking free from mistakes and limitations</p>
        </div>
      </div>
    </div>

  </div>
</div>


    <!-- Footer -->
    <footer class="bg-dark text-light text-center p-4 mt-5">
      <div class="container">
        <p class="mb-2">&copy; 2025 irrors | Built with ❤️ by AD Singh</p>

        <!-- Navigation Links -->
        <div>
          <a href="index.php" class="text-light mx-2 text-decoration-none"
            >Home</a
          >
          |
          <a href="upload.php" class="text-light mx-2 text-decoration-none"
            >Upload</a
          >
          |
          <a href="explore.php" class="text-light mx-2 text-decoration-none"
            >Explore</a
          >
          |
          <a href="https://t.me/irrors0beta">
      <img src="tele.png" alt="telegram logo" style="height: 20px; margin-right: 20px;">
    </a>
        </div>
      </div>
    </footer>

</body>
</html>
