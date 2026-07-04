<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch full user details from DB
$stmt = $conn->prepare("SELECT id, name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Count user's photos
$photo_count = 0;
$photo_stmt = $conn->prepare("SELECT COUNT(*) as count FROM photos WHERE user_id = ?");
$photo_stmt->bind_param("i", $user_id);
$photo_stmt->execute();
$photo_result = $photo_stmt->get_result();
if ($photo_result->num_rows > 0) {
    $photo_data = $photo_result->fetch_assoc();
    $photo_count = $photo_data['count'];
}
$photo_stmt->close();

// Get user's recent photos (last 3)
$recent_photos = [];
$recent_stmt = $conn->prepare("SELECT file_path, caption, created_at FROM photos WHERE user_id = ? ORDER BY created_at DESC LIMIT 3");
$recent_stmt->bind_param("i", $user_id);
$recent_stmt->execute();
$recent_result = $recent_stmt->get_result();
while ($row = $recent_result->fetch_assoc()) {
    $recent_photos[] = $row;
}
$recent_stmt->close();

// Calculate member since
$member_since = date('F Y', strtotime($user['created_at']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>My Profile - irrors</title>
    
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

        /* profile showcase content */
        .profile-showcase {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: 2rem 0;
        }

        .showcase-avatar {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 20px 30px -10px rgba(0,0,0,0.3);
            border: 4px solid rgba(255,255,255,0.2);
        }

        .showcase-avatar i {
            font-size: 5rem;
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

        .stats-showcase {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .stat-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(8px);
            padding: 1rem 1.5rem;
            border-radius: 60px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.15);
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: white;
        }

        .stat-label {
            font-size: 0.7rem;
            color: #94a3b8;
        }

        /* RIGHT SIDE — Profile Details */
        .profile-side {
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
            max-width: 520px;
            padding: 2rem;
            transition: transform 0.2s ease;
        }

        .glass-card:hover {
            transform: translateY(-3px);
        }

        .profile-header-icon {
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

        .profile-header-icon i {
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

        .info-group {
            margin-bottom: 1.5rem;
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 500;
            color: #1e293b;
            padding: 0.5rem 0;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value i {
            color: #667eea;
            width: 24px;
        }

        .recent-photos {
            margin-top: 1.5rem;
        }

        .recent-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 0.75rem;
        }

        .photo-grid {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .photo-thumb {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.2s;
            border: 2px solid #e2e8f0;
        }

        .photo-thumb:hover {
            transform: scale(1.05);
            border-color: #667eea;
        }

        .btn-custom {
            border-radius: 60px;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.2s;
            font-size: 0.9rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }

        .btn-logout {
            background: white;
            border: 2px solid #ef4444;
            color: #ef4444;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }

        .btn-home {
            border: 2px solid #cbd5e1;
            color: #64748b;
        }

        .btn-home:hover {
            background: #f1f5f9;
            border-color: #667eea;
            color: #667eea;
        }

        @media (max-width: 900px) {
            .split-container {
                flex-direction: column;
            }
            .brand-side {
                padding: 1.5rem;
                min-height: 380px;
            }
            .profile-side {
                padding: 2rem 1rem;
            }
            .glass-card {
                padding: 1.5rem;
            }
            .showcase-avatar {
                width: 100px;
                height: 100px;
            }
            .showcase-avatar i {
                font-size: 3rem;
            }
            .btn-custom {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .logo-wrapper {
                padding: 6px 16px;
            }
            .brand-text {
                font-size: 1.4rem;
            }
            .photo-thumb {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>
<body>

<div class="split-container">
  
    <!-- LEFT SIDE: Brand + Stats Showcase -->
    <div class="brand-side">
        <div class="brand-logo-area">
            <div class="logo-wrapper">
                <img src="logo/logo.png" alt="irrors" />
                <span class="brand-text">irrors <sup>βeta</sup></span>
            </div>
        </div>

        <div class="profile-showcase">
            <div class="showcase-avatar">
                <i class="bi bi-person-circle"></i>
            </div>
            
            <div class="stats-showcase">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $photo_count; ?></div>
                    <div class="stat-label">Photos Shared</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo date('Y'); ?></div>
                    <div class="stat-label">Active Since</div>
                </div>
            </div>
            
            <div class="showcase-quote">
                <i class="bi bi-quote me-1"></i> Your profile is your portfolio of 
                errors solved. Every photo represents a lesson learned and shared with the community.
            </div>
            
            <div class="mt-4">
                <div class="d-flex justify-content-center gap-2 opacity-75">
                    <i class="bi bi-shield-check text-success"></i>
                    <i class="bi bi-incognito text-info"></i>
                    <i class="bi bi-database-check text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="mt-auto text-start opacity-50 small" style="color:#8ba0ff;">
            <i class="bi bi-dot"></i> your journey, your errors, your growth
        </div>
    </div>

    <!-- RIGHT SIDE: Profile Details -->
    <div class="profile-side">
        <div class="glass-card">
            <div class="profile-header-icon">
                <i class="bi bi-person-badge-fill"></i>
            </div>
            <h2 class="text-center mb-1">My Profile</h2>
            <p class="text-center text-secondary mb-4" style="font-size: 0.85rem;">
                <i class="bi bi-shield-check me-1"></i> Your data is safe with us
            </p>

            <!-- Profile Information -->
            <!-- <div class="info-group">
                <div class="info-label">
                    <i class="bi bi-hash"></i> USER ID
                </div>
                <div class="info-value">
                    <i class="bi bi-person-badge"></i>
                    php echo htmlspecialchars($user['id']); 
                </div>
            </div> -->

            <div class="info-group">
                <div class="info-label">
                    <i class="bi bi-person-fill"></i> FULL NAME
                </div>
                <div class="info-value">
                    <i class="bi bi-person-circle"></i>
                    <?php echo htmlspecialchars($user['name']); ?>
                </div>
            </div>

            <div class="info-group">
                <div class="info-label">
                    <i class="bi bi-envelope-fill"></i> EMAIL ADDRESS
                </div>
                <div class="info-value">
                    <i class="bi bi-envelope"></i>
                    <?php echo htmlspecialchars($user['email']); ?>
                </div>
            </div>

            <div class="info-group">
                <div class="info-label">
                    <i class="bi bi-calendar-heart-fill"></i> MEMBER SINCE
                </div>
                <div class="info-value">
                    <i class="bi bi-calendar3"></i>
                    <?php echo $member_since; ?>
                </div>
            </div>

            <!-- Recent Photos Section -->
            <?php if (!empty($recent_photos)): ?>
            <div class="recent-photos">
                <div class="recent-title">
                    <i class="bi bi-images me-1"></i> RECENT UPLOADS
                </div>
                <div class="photo-grid">
                    <?php foreach ($recent_photos as $photo): ?>
                        <img src="<?php echo htmlspecialchars($photo['file_path']); ?>" 
                             class="photo-thumb" 
                             alt="<?php echo htmlspecialchars($photo['caption']); ?>"
                             title="<?php echo htmlspecialchars($photo['caption']); ?>"
                             onclick="window.location.href='explore.php'">
                    <?php endforeach; ?>
                    <?php if ($photo_count > 3): ?>
                        <div class="photo-thumb" style="background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                            +<?php echo ($photo_count - 3); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Action Buttons - Added Edit Profile button back -->
            <div class="d-flex gap-2 mt-4">
                <a href="index.php" class="btn btn-outline-secondary btn-custom btn-home">
                    <i class="bi bi-house-door-fill me-1"></i> Home
                </a>
                <a href="upload.php" class="btn btn-edit btn-custom">
                    <i class="bi bi-cloud-upload-fill me-1"></i> Upload
                </a>
                <a href="settings.php" class="btn btn-warning btn-custom">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <a href="logout.php" class="btn btn-logout btn-custom">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>

            <div class="text-center mt-4 pt-2 border-top">
                <small class="text-muted">
                    <i class="bi bi-bug-fill me-1"></i> Every error tells a story
                </small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>