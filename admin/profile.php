<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profileData = [
        'name' => sanitizeInput($_POST['name']),
        'tagline' => sanitizeInput($_POST['tagline']),
        'bio' => sanitizeInput($_POST['bio']),
        'email' => sanitizeInput($_POST['email']),
        'location' => sanitizeInput($_POST['location']),
        'github' => sanitizeInput($_POST['github']),
        'linkedin' => sanitizeInput($_POST['linkedin']),
        'twitter' => sanitizeInput($_POST['twitter'])
    ];
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadedImage = uploadFile($_FILES['image'], 'assets/images', 'profile');
        if ($uploadedImage) {
            $profileData['image'] = $uploadedImage;
        } else {
            $error = 'Failed to upload image. Please try again.';
        }
    }
    
    // Handle resume upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $uploadedResume = uploadFile($_FILES['resume'], 'assets/resume', 'resume');
        if ($uploadedResume) {
            $profileData['resume'] = $uploadedResume;
        } else {
            $error = 'Failed to upload resume. Please try again.';
        }
    }
    
    if (empty($error)) {
        // Get current profile ID
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT id FROM profile ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $profile = $stmt->fetch();
        
        if ($profile) {
            $profileData['id'] = $profile['id'];
            if (updateProfile($profileData)) {
                $message = 'Profile updated successfully!';
            } else {
                $error = 'Failed to update profile. Please try again.';
            }
        } else {
            // Create new profile if none exists
            $stmt = $pdo->prepare("
                INSERT INTO profile (name, tagline, bio, email, location, github, linkedin, twitter, image, resume) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            if ($stmt->execute([
                $profileData['name'], $profileData['tagline'], $profileData['bio'], 
                $profileData['email'], $profileData['location'], $profileData['github'], 
                $profileData['linkedin'], $profileData['twitter'], 
                $profileData['image'] ?? 'assets/images/Jithinimage.jpg',
                $profileData['resume'] ?? ''
            ])) {
                $message = 'Profile created successfully!';
            } else {
                $error = 'Failed to create profile. Please try again.';
            }
        }
    }
}

// Get current profile data
$profile = getProfileData();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Management - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Admin Panel</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="profile.php" class="nav-item active">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
                <a href="projects.php" class="nav-item">
                    <i class="fas fa-project-diagram"></i>
                    <span>Projects</span>
                </a>
                <a href="skills.php" class="nav-item">
                    <i class="fas fa-code"></i>
                    <span>Skills</span>
                </a>
                <a href="blog.php" class="nav-item">
                    <i class="fas fa-blog"></i>
                    <span>Blog</span>
                </a>
                <a href="messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
                <a href="analytics.php" class="nav-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
                            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Profile Management</h1>
                <div class="header-actions">
                    <a href="../index.php" target="_blank" class="btn btn-secondary">
                        <i class="fas fa-external-link-alt"></i> View Site
                    </a>
                </div>
            </header>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="content-card">
                <form method="POST" enctype="multipart/form-data" class="profile-form">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="tagline">Professional Tagline</label>
                            <input type="text" id="tagline" name="tagline" value="<?php echo htmlspecialchars($profile['tagline']); ?>">
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="bio">Bio/About Me</label>
                            <textarea id="bio" name="bio" rows="6"><?php echo htmlspecialchars($profile['bio']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profile['email']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="location">Location</label>
                            <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($profile['location']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="github">GitHub Profile</label>
                            <input type="url" id="github" name="github" value="<?php echo htmlspecialchars($profile['github']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="linkedin">LinkedIn Profile</label>
                            <input type="url" id="linkedin" name="linkedin" value="<?php echo htmlspecialchars($profile['linkedin']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="twitter">Twitter Profile</label>
                            <input type="url" id="twitter" name="twitter" value="<?php echo htmlspecialchars($profile['twitter']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Profile Image</label>
                            <input type="file" id="image" name="image" accept="image/*">
                            <?php if (!empty($profile['image'])): ?>
                                <div class="current-file">
                                    <p>Current: <?php echo basename($profile['image']); ?></p>
                                    <img src="../<?php echo $profile['image']; ?>" alt="Current profile image" style="max-width: 100px; height: auto;">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="resume">Resume/CV</label>
                            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx">
                            <?php if (!empty($profile['resume'])): ?>
                                <div class="current-file">
                                    <p>Current: <?php echo basename($profile['resume']); ?></p>
                                    <a href="../<?php echo $profile['resume']; ?>" target="_blank" class="btn btn-small">View Current Resume</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Profile
                        </button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
