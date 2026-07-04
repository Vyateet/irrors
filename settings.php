<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = ""; // success or danger

// Fetch current user info
$sql = "SELECT name, email FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name  = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $new_pass  = trim($_POST['password']);

    // Validation
    if (empty($new_name) || empty($new_email)) {
        $message = "❌ Name and email cannot be empty!";
        $message_type = "danger";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Please enter a valid email address!";
        $message_type = "danger";
    } else {
        if (!empty($new_pass)) {
            // If password is updated → hash it
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $new_name, $new_email, $hashed_pass, $user_id);
        } else {
            // Update without changing password
            $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $new_name, $new_email, $user_id);
        }

        if ($stmt->execute()) {
            $message = "✅ Profile updated successfully!";
            $message_type = "success";
            // Update session values
            $_SESSION['name'] = $new_name;
            // Refresh user data
            $user['name'] = $new_name;
            $user['email'] = $new_email;
        } else {
            $message = "❌ Error updating profile: " . $conn->error;
            $message_type = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>Settings - irrors</title>
    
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

        /* LEFT SIDE — Brand showcase */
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

        .brand-side::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 40%, rgba(102,126,234,0.15) 0%, transparent 60%);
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

        /* settings showcase content */
        .settings-showcase {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: 2rem 0;
        }

        .showcase-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 20px 30px -10px rgba(0,0,0,0.3);
            border: 4px solid rgba(255,255,255,0.2);
        }

        .showcase-icon i {
            font-size: 4rem;
            color: white;
        }

        .showcase-quote {
            color: #b9c7ff;
            font-size: 1rem;
            max-width: 80%;
            margin: 1.5rem auto 0;
            font-style: italic;
            border-left: 3px solid #667eea;
            padding-left: 1rem;
            text-align: left;
        }

        .security-tips {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .tip-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(8px);
            padding: 0.8rem 1.2rem;
            border-radius: 60px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.15);
            font-size: 0.75rem;
            color: #e0e7ff;
        }

        .tip-card i {
            margin-right: 0.5rem;
            color: #667eea;
        }

        /* RIGHT SIDE — Settings Form */
        .settings-side {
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
            box-shadow: 0 30px 50px -20px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 500px;
            padding: 2rem;
            transition: transform 0.2s ease;
        }

        .glass-card:hover {
            transform: translateY(-3px);
        }

        .settings-header-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 30px;
            margin: 0 auto 1rem auto;
            box-shadow: 0 12px 20px -10px rgba(102,126,234,0.4);
        }

        .settings-header-icon i {
            font-size: 2.2rem;
            color: white;
        }

        h2 {
            font-weight: 800;
            background: linear-gradient(120deg, #1e293b, #667eea);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        .form-group {
            margin-bottom: 1.5rem;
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
            z-index: 1;
        }

        .form-control-custom {
            border-radius: 60px;
            padding: 0.85rem 1.2rem 0.85rem 2.8rem;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            font-size: 0.95rem;
            transition: all 0.2s;
            width: 100%;
        }

        .form-control-custom:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102,126,234,0.15);
            outline: none;
        }

        .password-hint {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 0.5rem;
            margin-left: 1rem;
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 60px;
            padding: 0.85rem;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s;
            width: 100%;
            color: white;
        }

        .btn-save:hover {
            transform: scale(0.98);
            box-shadow: 0 4px 12px rgba(102,126,234,0.4);
        }

        .btn-custom {
            border-radius: 60px;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
        }

        .alert-custom {
            border-radius: 60px;
            border: none;
            font-size: 0.85rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 900px) {
            .split-container {
                flex-direction: column;
            }
            .brand-side {
                padding: 1.5rem;
                min-height: 380px;
            }
            .settings-side {
                padding: 2rem 1rem;
            }
            .glass-card {
                padding: 1.5rem;
            }
            .showcase-icon {
                width: 90px;
                height: 90px;
            }
            .showcase-icon i {
                font-size: 3rem;
            }
        }

        @media (max-width: 480px) {
            .logo-wrapper {
                padding: 6px 16px;
            }
            .brand-text {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>

<div class="split-container">
  
    <!-- LEFT SIDE: Brand + Security Tips -->
    <div class="brand-side">
        <div class="brand-logo-area">
            <div class="logo-wrapper">
                <img src="logo/logo.png" alt="irrors" />
                <span class="brand-text">irrors <sup>βeta</sup></span>
            </div>
        </div>

        <div class="settings-showcase">
            <div class="showcase-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            
            <div class="security-tips">
                <div class="tip-card">
                    <i class="bi bi-key-fill"></i> Strong Password
                </div>
                <div class="tip-card">
                    <i class="bi bi-envelope-check-fill"></i> Valid Email
                </div>
                <div class="tip-card">
                    <i class="bi bi-incognito"></i> Privacy First
                </div>
            </div>
            
            <div class="showcase-quote">
                <i class="bi bi-quote me-1"></i> Keep your account secure. 
                Update your information regularly and use a strong, unique password to protect your profile.
            </div>
            
            <div class="mt-4">
                <div class="d-flex justify-content-center gap-3 opacity-75">
                    <i class="bi bi-fingerprint text-primary fs-5"></i>
                    <i class="bi bi-shield-check text-success fs-5"></i>
                    <i class="bi bi-lock-fill text-info fs-5"></i>
                </div>
            </div>
        </div>
        
        <div class="mt-auto text-start opacity-50 small" style="color:#8ba0ff;">
            <i class="bi bi-dot"></i> protect your digital identity
        </div>
    </div>

    <!-- RIGHT SIDE: Settings Form -->
    <div class="settings-side">
        <div class="glass-card">
            <div class="settings-header-icon">
                <i class="bi bi-gear-fill"></i>
            </div>
            <h2 class="text-center mb-1">Account Settings</h2>
            <p class="text-center text-secondary mb-4" style="font-size: 0.85rem;">
                <i class="bi bi-shield-check me-1"></i> Manage your profile information
            </p>

            <!-- Message Display -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-custom">
                    <i class="bi <?php echo $message_type == 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Action Buttons (Profile & Home) -->
            <div class="d-flex gap-2 mb-4">
                <a href="profile.php" class="btn btn-outline-secondary rounded-pill flex-grow-1 btn-custom">
                    <i class="bi bi-person-circle me-1"></i> Profile
                </a>
                <a href="index.php" class="btn btn-outline-primary rounded-pill flex-grow-1 btn-custom">
                    <i class="bi bi-house-door-fill me-1"></i> Home
                </a>
            </div>

            <form method="POST" action="settings.php">
                <!-- Name Field -->
                <div class="form-group">
                    <div class="input-icon-group">
                        <span class="input-icon"><i class="bi bi-person-fill"></i></span>
                        <input 
                            type="text" 
                            name="name" 
                            class="form-control-custom" 
                            value="<?php echo htmlspecialchars($user['name']); ?>" 
                            required
                            placeholder="Full Name"
                        />
                    </div>
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <div class="input-icon-group">
                        <span class="input-icon"><i class="bi bi-envelope-fill"></i></span>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control-custom" 
                            value="<?php echo htmlspecialchars($user['email']); ?>" 
                            required
                            placeholder="Email Address"
                        />
                    </div>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <div class="input-icon-group">
                        <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control-custom" 
                            placeholder="New Password (leave blank to keep current)"
                        />
                    </div>
                    <div class="password-hint">
                        <i class="bi bi-info-circle-fill me-1"></i> 
                        Leave password field empty if you don't want to change it
                    </div>
                </div>

                <button type="submit" class="btn-save">
                    <i class="bi bi-save-fill me-2"></i> Save Changes
                </button>
            </form>

            <div class="text-center mt-4 pt-2 border-top">
                <small class="text-muted">
                    <i class="bi bi-bug-fill me-1"></i> Your security matters to us
                </small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>