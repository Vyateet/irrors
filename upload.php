<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$upload_error = '';
$upload_success = '';

// Fetch user's name
$user_name = $_SESSION['name'] ?? 'User';

// Handle upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["photo"])) {
    $targetDir = "upload/";
    
    // Create directory if not exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["photo"]["name"]));
    $targetFile = $targetDir . $fileName;

    // Check if file is an image
    $check = getimagesize($_FILES["photo"]["tmp_name"]);
    if ($check === false) {
        $upload_error = "❌ File is not an image. Please upload JPG, PNG, or GIF files only.";
    } 
    elseif ($_FILES["photo"]["size"] > 10000000) {
        $upload_error = "❌ File is too large. Maximum size is 10MB.";
    }
    else {
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $caption = trim($_POST['caption']);
            $tags = trim($_POST['tags']);
            $user_id = $_SESSION['user_id'];

            $stmt = $conn->prepare("INSERT INTO photos (user_id, file_path, caption, tags, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("isss", $user_id, $targetFile, $caption, $tags);

            if ($stmt->execute()) {
                $upload_success = "✅ Photo uploaded successfully! Redirecting...";
                echo "<script>setTimeout(function(){ window.location.href = 'explore.php'; }, 1500);</script>";
            } else {
                $upload_error = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $upload_error = "❌ Error uploading file. Please check folder permissions.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>Share Error - irrors</title>
    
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

        /* LEFT SIDE — Brand showcase with upload inspiration */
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

        /* showcase content */
        .upload-showcase {
            position: relative;
            z-index: 2;
            text-align: center;
            margin: 2rem 0;
        }

        .showcase-image {
            max-width: 85%;
            border-radius: 48px;
            box-shadow: 0 25px 45px -12px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.08);
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
        }

        .showcase-image:hover {
            transform: scale(1.02);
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

        .feature-badges {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .feature-item {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(8px);
            padding: 8px 20px;
            border-radius: 60px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(255,255,255,0.15);
            color: #e0e7ff;
        }

        .feature-item i {
            margin-right: 8px;
            color: #667eea;
        }

        .stats-row {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 2rem;
        }

        .stat {
            text-align: center;
        }

        .stat-number {
            font-size: 1.5rem;
            font-weight: 800;
            color: white;
        }

        .stat-label {
            font-size: 0.7rem;
            color: #94a3b8;
        }

        /* RIGHT SIDE — Upload Form */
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
            box-shadow: 0 30px 50px -20px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 480px;
            padding: 2rem;
            transition: transform 0.2s ease;
        }

        .glass-card:hover {
            transform: translateY(-3px);
        }

        .form-header-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 24px;
            margin: 0 auto 1rem auto;
            box-shadow: 0 12px 20px -10px rgba(102,126,234,0.4);
        }

        .form-header-icon i {
            font-size: 2rem;
            color: white;
        }

        h3 {
            font-weight: 800;
            background: linear-gradient(120deg, #1e293b, #667eea);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        /* Drag & Drop Area */
        .drag-area {
            border: 2px dashed #cbd5e1;
            border-radius: 1rem;
            padding: 1.5rem;
            text-align: center;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .drag-area:hover {
            border-color: #667eea;
            background: #f1f5f9;
        }

        .drag-area.dragover {
            border-color: #667eea;
            background: #eef2ff;
        }

        .drag-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        .file-input-hidden {
            display: none;
        }

        .preview-container {
            margin-bottom: 1.5rem;
            display: none;
            text-align: center;
        }

        .preview-image {
            max-width: 100%;
            max-height: 200px;
            border-radius: 1rem;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }

        .form-control-custom {
            border-radius: 60px;
            padding: 0.75rem 1.2rem 0.75rem 2.8rem;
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

        .input-icon-group {
            position: relative;
            margin-bottom: 1.2rem;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
        }

        .btn-upload {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 60px;
            padding: 0.8rem;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.2s;
            width: 100%;
            color: white;
        }

        .btn-upload:hover {
            transform: scale(0.98);
            box-shadow: 0 4px 12px rgba(102,126,234,0.4);
        }

        .btn-outline-custom {
            border-radius: 60px;
            padding: 0.5rem 1.2rem;
            font-weight: 500;
        }

        .alert-custom {
            border-radius: 60px;
            border: none;
            font-size: 0.8rem;
            padding: 0.6rem 1rem;
            margin-bottom: 1rem;
        }

        .tags-hint {
            font-size: 0.65rem;
            color: #64748b;
            margin-top: -0.5rem;
            margin-bottom: 1rem;
            margin-left: 1rem;
        }

        @media (max-width: 900px) {
            .split-container {
                flex-direction: column;
            }
            .brand-side {
                padding: 1.5rem;
                min-height: 380px;
            }
            .showcase-image {
                max-width: 60%;
            }
            .form-side {
                padding: 2rem 1rem;
            }
            .feature-badges {
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .logo-wrapper {
                padding: 6px 16px;
            }
            .brand-text {
                font-size: 1.4rem;
            }
            .glass-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="split-container">
  
    <!-- LEFT SIDE: Brand + Upload Inspiration -->
    <div class="brand-side">
        <div class="brand-logo-area">
            <div class="logo-wrapper">
                <img src="logo/logo.png" alt="irrors" />
                <span class="brand-text">irrors <sup>βeta</sup></span>
            </div>
        </div>

        <div class="upload-showcase">
            <!-- Inspirational image about sharing errors -->
            <img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png" 
                 alt="Share errors" 
                 class="showcase-image"
                 style="background: rgba(255,255,255,0.03); padding: 12px;">
            
            <div class="feature-badges">
                <div class="feature-item"><i class="bi bi-camera-fill"></i> Screenshot</div>
                <div class="feature-item"><i class="bi bi-chat-fill"></i> Describe</div>
                <div class="feature-item"><i class="bi bi-tag-fill"></i> Tag it</div>
            </div>
            
            <div class="showcase-quote">
                <i class="bi bi-quote me-1"></i> Every error you share helps someone 
                solve the same problem tomorrow. Your mistake could be someone's breakthrough.
            </div>
            
            <div class="stats-row">
                <div class="stat">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Errors Shared</div>
                </div>
                <div class="stat">
                    <div class="stat-number">5K+</div>
                    <div class="stat-label">Developers</div>
                </div>
                <div class="stat">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Tags</div>
                </div>
            </div>
        </div>
        
        <div class="mt-auto text-start opacity-50 small" style="color:#8ba0ff;">
            <i class="bi bi-dot"></i> learn. share. grow.
        </div>
    </div>

    <!-- RIGHT SIDE: Upload Form -->
    <div class="form-side">
        <div class="glass-card">
            <div class="form-header-icon">
                <i class="bi bi-cloud-upload-fill"></i>
            </div>
            <h3 class="text-center mb-1">Share your error</h3>
            <p class="text-center text-secondary mb-4" style="font-size: 0.85rem;">
                Hello, <?php echo htmlspecialchars($user_name); ?>! Turn your bug into knowledge
            </p>

            <!-- Action Buttons (Explore & Profile) -->
            <div class="d-flex gap-2 mb-4">
                <a href="explore.php" class="btn btn-outline-secondary rounded-pill flex-grow-1 btn-outline-custom">
                    <i class="bi bi-compass-fill me-1"></i> Explore
                </a>
                <a href="profile.php" class="btn btn-outline-primary rounded-pill flex-grow-1 btn-outline-custom">
                    <i class="bi bi-person-circle me-1"></i> Profile
                </a>
            </div>

            <!-- Success/Error Messages -->
            <?php if ($upload_success): ?>
                <div class="alert alert-success alert-custom">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo $upload_success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($upload_error): ?>
                <div class="alert alert-danger alert-custom">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $upload_error; ?>
                </div>
            <?php endif; ?>

            <form action="upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">
                <!-- Drag & Drop Area -->
                <div class="drag-area" id="dragArea">
                    <i class="bi bi-cloud-arrow-up drag-icon"></i>
                    <p class="mb-1 small"><strong>Click to browse</strong> or drag & drop</p>
                    <p class="small text-muted mb-0">JPG, PNG, GIF (Max 10MB)</p>
                    <input type="file" name="photo" id="fileInput" class="file-input-hidden" accept="image/jpeg,image/png,image/jpg,image/gif" required>
                </div>
                
                <!-- Image Preview -->
                <div class="preview-container" id="previewContainer">
                    <img id="previewImage" class="preview-image" alt="Preview">
                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="removePreview">
                        <i class="bi bi-trash3-fill me-1"></i> Remove
                    </button>
                </div>
                
                <!-- Caption -->
                <div class="input-icon-group">
                    <span class="input-icon"><i class="bi bi-chat-quote-fill"></i></span>
                    <input type="text" name="caption" class="form-control-custom" 
                           placeholder="What error is this? (e.g., 404 not found...)" 
                           required maxlength="200" />
                </div>
                
                <!-- Tags -->
                <div class="input-icon-group">
                    <span class="input-icon"><i class="bi bi-hash"></i></span>
                    <input type="text" name="tags" class="form-control-custom" 
                           placeholder="Tags (e.g., javascript, php, debug)" />
                </div>
                <div class="tags-hint">
                    <i class="bi bi-info-circle-fill me-1"></i> Separate tags with commas
                </div>
                
                <button type="submit" class="btn-upload" id="submitBtn">
                    <i class="bi bi-cloud-upload-fill me-2"></i> Share Error
                </button>
            </form>
            
            <div class="text-center mt-4 pt-2 border-top">
                <small class="text-muted">
                    <i class="bi bi-bug-fill me-1"></i> Every error tells a story
                </small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Drag & Drop functionality
    const dragArea = document.getElementById('dragArea');
    const fileInput = document.getElementById('fileInput');
    const previewContainer = document.getElementById('previewContainer');
    const previewImage = document.getElementById('previewImage');
    const removePreview = document.getElementById('removePreview');
    
    dragArea.addEventListener('click', () => fileInput.click());
    
    dragArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dragArea.classList.add('dragover');
    });
    
    dragArea.addEventListener('dragleave', () => {
        dragArea.classList.remove('dragover');
    });
    
    dragArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dragArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            handleFilePreview(files[0]);
        }
    });
    
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) handleFilePreview(e.target.files[0]);
    });
    
    function handleFilePreview(file) {
        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('❌ Please upload an image file (JPG, PNG, or GIF)');
            fileInput.value = '';
            return;
        }
        if (file.size > 10000000) {
            alert('❌ File is too large. Maximum size is 10MB');
            fileInput.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImage.src = e.target.result;
            previewContainer.style.display = 'block';
            dragArea.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
    
    removePreview.addEventListener('click', () => {
        fileInput.value = '';
        previewContainer.style.display = 'none';
        dragArea.style.display = 'block';
        previewImage.src = '';
    });
    
    document.getElementById('uploadForm').addEventListener('submit', (e) => {
        if (!fileInput.files.length) {
            e.preventDefault();
            alert('❌ Please select an image to upload');
        }
    });
</script>

</body>
</html>