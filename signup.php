<?php
session_start();
include 'config.php'; // Adjust path to your database config

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } else {
        // Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $error_message = "An account with this email already exists. Please <a href='login.php' class='alert-link'>login</a> instead.";
        } else {
            // Hash password and insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("sss", $name, $email, $hashed_password);
            
            if ($insert_stmt->execute()) {
                $success_message = "Account created successfully! Redirecting to login...";
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'login.php';
                    }, 2000);
                </script>";
            } else {
                $error_message = "Something went wrong. Please try again later.";
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>Join irrors — Secure error sharing community</title>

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

    /* RIGHT SIDE — Signup form (modern glass) */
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
      max-width: 460px;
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

    .btn-signup {
      background: linear-gradient(105deg, #0d6efd, #0a58ca);
      border: none;
      border-radius: 60px;
      padding: 0.8rem;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.2s;
      box-shadow: 0 8px 18px rgba(13,110,253,0.25);
    }

    .btn-signup:hover {
      transform: scale(0.98);
      background: linear-gradient(105deg, #0b5ed7, #094ca8);
      box-shadow: 0 4px 12px rgba(13,110,253,0.4);
    }

    .login-link {
      color: #0d6efd;
      font-weight: 600;
      text-decoration: none;
    }

    .login-link:hover {
      text-decoration: underline;
    }

    .password-hint {
      font-size: 0.7rem;
      margin-top: 6px;
      margin-left: 12px;
      color: #475569;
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
  </style>
</head>
<body>

<div class="split-container">
  
  <!-- LEFT SIDE: Brand + Secure Image Showcase -->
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
        <i class="bi bi-quote me-1"></i> Your errors, your learnings — protected with top-tier security. Join thousands of developers who trust irrors.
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

  <!-- RIGHT SIDE: Signup Form -->
  <div class="form-side">
    <div class="glass-card">
      <div class="form-header-icon">
        <i class="bi bi-person-plus-fill"></i>
      </div>
      <h3 class="text-center mb-1">Create account</h3>
      <p class="text-center text-secondary mb-4" style="font-size: 0.85rem;">Join the secure error-sharing network</p>

      <!-- Display error message if any -->
      <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-custom mb-4" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i>
          <?php echo $error_message; ?>
        </div>
      <?php endif; ?>

      <!-- Display success message if any -->
      <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-custom mb-4" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>
          <?php echo $success_message; ?>
        </div>
      <?php endif; ?>

      <form method="POST" id="signupForm">
        <!-- Full Name -->
        <div class="mb-3">
          <div class="input-icon-group">
            <span class="input-icon"><i class="bi bi-person-badge"></i></span>
            <input
              type="text"
              name="name"
              id="fullName"
              class="form-control form-control-custom"
              placeholder="Full name"
              required
              autocomplete="name"
              value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
            />
          </div>
        </div>

        <!-- Email -->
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

        <!-- Password -->
        <div class="mb-2">
          <div class="input-icon-group">
            <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
            <input
              type="password"
              name="password"
              id="password"
              class="form-control form-control-custom"
              placeholder="Password"
              required
              autocomplete="new-password"
            />
          </div>
          <div class="password-hint" id="pwdHint">
            <i class="bi bi-info-circle-fill me-1"></i> 6+ characters recommended
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
          <div class="input-icon-group">
            <span class="input-icon"><i class="bi bi-shield-lock-fill"></i></span>
            <input
              type="password"
              name="confirm_password"
              id="confirmPassword"
              class="form-control form-control-custom"
              placeholder="Confirm password"
              required
              autocomplete="off"
            />
          </div>
          <div id="confirmMatchMsg" class="small mt-1 ms-2" style="font-size: 0.7rem;"></div>
        </div>

        <button type="submit" class="btn btn-signup w-100 text-white">
          <i class="bi bi-check-circle-fill me-2"></i> Sign Up
        </button>
      </form>

      <p class="text-center mt-4 mb-0" style="font-size: 0.9rem;">
        Already have an account? 
        <a href="login.php" class="login-link">Log in</a>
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

<!-- UX enhancements -->
<script>
  (function() {
    const passwordField = document.getElementById('password');
    const confirmField = document.getElementById('confirmPassword');
    const confirmMsg = document.getElementById('confirmMatchMsg');
    const pwdHint = document.getElementById('pwdHint');
    const form = document.getElementById('signupForm');

    function validateMatch() {
      if (!confirmField) return;
      const pwd = passwordField?.value || '';
      const confirm = confirmField.value;
      
      if (confirm.length === 0) {
        confirmMsg.innerHTML = '';
        confirmMsg.classList.remove('text-success', 'text-danger');
        return;
      }
      
      if (pwd === confirm) {
        confirmMsg.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Passwords match';
        confirmMsg.classList.add('text-success');
        confirmMsg.classList.remove('text-danger');
      } else {
        confirmMsg.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Passwords do not match';
        confirmMsg.classList.add('text-danger');
        confirmMsg.classList.remove('text-success');
      }
    }

    function updatePasswordStrength() {
      if (!passwordField) return;
      const pwd = passwordField.value;
      if (pwd.length === 0) {
        pwdHint.innerHTML = '<i class="bi bi-info-circle-fill me-1"></i> 6+ characters recommended';
        pwdHint.style.color = '#64748b';
        return;
      }
      
      if (pwd.length < 6) {
        pwdHint.innerHTML = '<i class="bi bi-shield-exclamation me-1"></i> Use at least 6 characters';
        pwdHint.style.color = '#f97316';
      } else if (pwd.length >= 8 && /[0-9]/.test(pwd) && /[a-zA-Z]/.test(pwd)) {
        pwdHint.innerHTML = '<i class="bi bi-shield-check me-1"></i> Strong password!';
        pwdHint.style.color = '#10b981';
      } else {
        pwdHint.innerHTML = '<i class="bi bi-shield-shaded me-1"></i> Good — add numbers for extra strength';
        pwdHint.style.color = '#3b82f6';
      }
    }

    if (passwordField) {
      passwordField.addEventListener('input', function() {
        updatePasswordStrength();
        validateMatch();
      });
    }
    
    if (confirmField) {
      confirmField.addEventListener('input', validateMatch);
    }
    
    validateMatch();
  })();
</script>

</body>
</html>