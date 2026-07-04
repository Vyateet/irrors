<?php
session_start();
include 'config.php';

$error = '';
$success_message = '';

// Check if user just signed up (optional success message)
if (isset($_GET['signup']) && $_GET['signup'] == 'success') {
    $success_message = "Account created successfully! Please login below.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "❌ Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name']    = $row['name'];
                header("Location: index.php");
                exit;
            } else {
                $error = "❌ Wrong password. Please try again.";
            }
        } else {
            $error = "❌ No account found with this email. <a href='signup.php' class='alert-link'>Create one now</a>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>Login — irrors | Share errors securely</title>

  <!-- Bootstrap 5 + Icons + Google Fonts -->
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
      background: #0a0c10;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Split screen layout */
    .split-container {
      display: flex;
      min-height: 100vh;
      width: 100%;
    }

    /* LEFT SIDE — Brand showcase with security imagery */
    .brand-side {
      flex: 1;
      background: linear-gradient(135deg, #0b1120 0%, #111827 100%);
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 2.5rem;
      overflow: hidden;
    }

    /* animated mesh gradient overlay */
    .brand-side::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 30% 40%, rgba(13,110,253,0.12) 0%, transparent 60%);
      pointer-events: none;
    }

    /* brand logo area */
    .brand-logo-area {
      position: relative;
      z-index: 2;
    }

    .logo-wrapper {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(8px);
      padding: 10px 24px 10px 20px;
      border-radius: 80px;
      border: 1px solid rgba(255,255,255,0.1);
    }

    .logo-wrapper img {
      height: 44px;
      filter: drop-shadow(0 2px 8px rgba(0,0,0,0.2));
    }

    .brand-text {
      font-size: 1.9rem;
      font-weight: 800;
      background: linear-gradient(120deg, #ffffff, #9ac6ff);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.5px;
    }

    .brand-text sup {
      font-size: 0.7rem;
      background: none;
      -webkit-background-clip: unset;
      color: #6c8eff;
    }

    /* secure image showcase area */
    .secure-showcase {
      position: relative;
      z-index: 2;
      text-align: center;
      margin: 2rem 0;
    }

    .shield-graphic {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      margin-bottom: 2rem;
    }

    .main-security-img {
      max-width: 85%;
      border-radius: 48px;
      box-shadow: 0 25px 45px -12px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.08);
      transition: transform 0.3s ease;
    }

    .main-security-img:hover {
      transform: scale(1.02);
    }

    .trust-badge {
      display: flex;
      justify-content: center;
      gap: 2rem;
      margin-top: 2rem;
      flex-wrap: wrap;
    }

    .badge-item {
      background: rgba(255,255,255,0.06);
      backdrop-filter: blur(8px);
      padding: 8px 20px;
      border-radius: 60px;
      font-size: 0.8rem;
      font-weight: 500;
      border: 1px solid rgba(255,255,255,0.15);
      color: #e0e7ff;
    }

    .badge-item i {
      margin-right: 8px;
      color: #4c9aff;
    }

    .quote-text {
      color: #b9c7ff;
      font-size: 0.9rem;
      max-width: 80%;
      margin: 1.5rem auto 0;
      font-style: italic;
      border-left: 3px solid #3b82f6;
      padding-left: 1rem;
    }

    /* RIGHT SIDE — Login form (modern glass) */
    .form-side {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
      padding: 2rem;
    }

    .glass-card {
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(2px);
      border-radius: 2rem;
      box-shadow: 0 30px 50px -20px rgba(0, 0, 0, 0.25), 0 0 0 1px rgba(0, 0, 0, 0.02);
      width: 100%;
      max-width: 440px;
      padding: 2.2rem 2rem;
      transition: transform 0.2s ease;
    }

    .glass-card:hover {
      transform: translateY(-3px);
    }

    .form-header-icon {
      background: linear-gradient(145deg, #0d6efd, #0a58ca);
      width: 56px;
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 24px;
      margin: 0 auto 1rem auto;
      box-shadow: 0 12px 20px -10px rgba(13,110,253,0.35);
    }

    .form-header-icon i {
      font-size: 1.8rem;
      color: white;
    }

    h3 {
      font-weight: 800;
      background: linear-gradient(120deg, #1e293b, #2563eb);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      letter-spacing: -0.3px;
    }

    .form-control-custom {
      border-radius: 60px;
      padding: 0.75rem 1.2rem 0.75rem 2.8rem;
      border: 1.5px solid #e2e8f0;
      background: #ffffff;
      font-size: 0.95rem;
      transition: all 0.2s;
    }

    .form-control-custom:focus {
      border-color: #0d6efd;
      box-shadow: 0 0 0 4px rgba(13,110,253,0.12);
      outline: none;
    }

    .input-icon-group {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      font-size: 1.1rem;
      pointer-events: none;
    }

    .btn-login {
      background: linear-gradient(105deg, #0d6efd, #0a58ca);
      border: none;
      border-radius: 60px;
      padding: 0.8rem;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.2s;
      box-shadow: 0 8px 18px rgba(13,110,253,0.25);
    }

    .btn-login:hover {
      transform: scale(0.98);
      background: linear-gradient(105deg, #0b5ed7, #094ca8);
      box-shadow: 0 4px 12px rgba(13,110,253,0.4);
    }

    .signup-link {
      color: #0d6efd;
      font-weight: 600;
      text-decoration: none;
    }

    .signup-link:hover {
      text-decoration: underline;
    }

    /* Alert styling */
    .alert-custom {
      border-radius: 60px;
      border: none;
      font-size: 0.85rem;
      padding: 0.75rem 1rem;
    }

    /* responsive: stack on mobile */
    @media (max-width: 900px) {
      .split-container {
        flex-direction: column;
      }
      .brand-side {
        padding: 1.5rem;
        min-height: 380px;
      }
      .secure-showcase .main-security-img {
        max-width: 70%;
      }
      .brand-side .quote-text {
        max-width: 95%;
      }
      .form-side {
        padding: 2rem 1rem;
      }
      .glass-card {
        padding: 1.8rem;
      }
    }

    @media (max-width: 480px) {
      .logo-wrapper {
        padding: 6px 16px;
      }
      .brand-text {
        font-size: 1.4rem;
      }
      .badge-item {
        padding: 4px 14px;
        font-size: 0.7rem;
      }
    }

    /* Password show/hide button styling */
    .password-toggle {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      z-index: 5;
    }
    .password-toggle:hover {
      color: #0d6efd;
    }
  </style>
</head>
<body>

<div class="split-container">
  
  <!-- LEFT SIDE: Brand + Secure Image Showcase (same as signup) -->
  <div class="brand-side">
    <div class="brand-logo-area">
      <div class="logo-wrapper">
        <img src="logo/logo.png" alt="irrors secure logo" />
        <span class="brand-text">irrors <sup>βeta</sup></span>
      </div>
    </div>

    <div class="secure-showcase">
      <div class="shield-graphic">
        <img src="https://cdn-icons-png.flaticon.com/512/2917/2917995.png" 
             alt="secure shield" 
             class="main-security-img"
             style="background: rgba(255,255,255,0.03); border-radius: 32px; padding: 8px; max-width: 220px;">
      </div>
      
      <div class="trust-badge">
        <div class="badge-item"><i class="bi bi-shield-lock-fill"></i> End-to-end encrypted</div>
        <div class="badge-item"><i class="bi bi-incognito"></i> Private & safe</div>
        <div class="badge-item"><i class="bi bi-database-check"></i> GDPR ready</div>
      </div>
      
      <div class="quote-text">
        <i class="bi bi-quote me-1"></i> Welcome back! Access your errors, insights, and connect with fellow developers.
      </div>
      
      <div class="mt-4 d-flex justify-content-center gap-3 opacity-75">
        <i class="bi bi-fingerprint text-primary fs-4"></i>
        <i class="bi bi-shield-check text-success fs-4"></i>
        <i class="bi bi-lock-fill text-info fs-4"></i>
      </div>
    </div>
    
    <div class="mt-auto text-start opacity-50 small" style="color:#8ba0ff;">
      <i class="bi bi-dot"></i> error-driven community
    </div>
  </div>

  <!-- RIGHT SIDE: Login Form -->
  <div class="form-side">
    <div class="glass-card">
      <div class="form-header-icon">
        <i class="bi bi-box-arrow-in-right"></i>
      </div>
      <h3 class="text-center mb-1">Welcome back</h3>
      <p class="text-center text-secondary mb-4" style="font-size: 0.85rem;">Login to share and explore errors</p>

      <!-- Display success message from signup -->
      <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-custom mb-4" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>
          <?php echo $success_message; ?>
        </div>
      <?php endif; ?>

      <!-- Display error message if any -->
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-custom mb-4" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <?php echo $error; ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" id="loginForm">
        <!-- Email Field -->
        <div class="mb-3">
          <div class="input-icon-group">
            <span class="input-icon"><i class="bi bi-envelope-fill"></i></span>
            <input
              type="email"
              name="email"
              id="email"
              class="form-control form-control-custom"
              placeholder="Email address"
              required
              autocomplete="email"
              value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
            />
          </div>
        </div>

        <!-- Password Field with show/hide toggle -->
        <div class="mb-4">
          <div class="input-icon-group" style="position: relative;">
            <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
            <input
              type="password"
              name="password"
              id="password"
              class="form-control form-control-custom"
              placeholder="Password"
              required
              autocomplete="current-password"
              style="padding-right: 3rem;"
            />
            <button type="button" class="password-toggle" id="togglePassword">
              <i class="bi bi-eye-slash" id="toggleIcon"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-login w-100 text-white">
          <i class="bi bi-box-arrow-in-right me-2"></i> Login
        </button>
      </form>

      <p class="text-center mt-4 mb-0" style="font-size: 0.9rem;">
        Don't have an account? 
        <a href="signup.php" class="signup-link">Sign up now</a>
      </p>

      <div class="text-center mt-4 pt-2 border-top">
        <small class="text-muted">
          <i class="bi bi-bug-fill me-1"></i> Share errors, grow together — securely.
        </small>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<?php include 'footer.php'?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Password show/hide toggle script -->
<script>
  (function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (togglePassword && passwordField) {
      togglePassword.addEventListener('click', function() {
        // Toggle the type attribute
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        
        // Toggle the icon
        if (type === 'password') {
          toggleIcon.classList.remove('bi-eye');
          toggleIcon.classList.add('bi-eye-slash');
        } else {
          toggleIcon.classList.remove('bi-eye-slash');
          toggleIcon.classList.add('bi-eye');
        }
      });
    }

    // Optional: preserve email if coming back with error
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('signup') === 'success') {
      // auto-focus on email field after signup
      const emailField = document.getElementById('email');
      if (emailField) emailField.focus();
    }
  })();
</script>

</body>
</html>