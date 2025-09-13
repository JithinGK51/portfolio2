<?php
require_once __DIR__ . '/../config/database.php';


// Profile functions
function getProfileData() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM profile ORDER BY id DESC LIMIT 1");
        $stmt->execute();
        $profile = $stmt->fetch();
        
        if (!$profile) {
            // Return default profile if none exists
            return [
                'name' => 'Your Name',
                'tagline' => 'Full-Stack Developer',
                'bio' => 'Welcome to my portfolio!',
                'image' => 'assets/images/Jithinimage.jpg',
                'resume' => '',
                'email' => 'your.email@example.com',
                'location' => 'Your Location',
                'github' => '',
                'linkedin' => '',
                'twitter' => ''
            ];
        }
        
        // Set default image if none exists
        if (empty($profile['image'])) {
            $profile['image'] = 'assets/images/Jithinimage.jpg';
        }
        
        return $profile;
    } catch (PDOException $e) {
        error_log("Error getting profile: " . $e->getMessage());
        return [];
    }
}

function updateProfile($data) {
    try {
        $pdo = getDBConnection();
        
        // Get old image and resume paths before updating
        $stmt = $pdo->prepare("SELECT image, resume FROM profile WHERE id = ?");
        $stmt->execute([$data['id']]);
        $oldProfile = $stmt->fetch();
        
        // Check if new image is provided
        $newImage = $data['image'] ?? $oldProfile['image'] ?? 'assets/images/Jithinimage.jpg';
        
        // Check if new resume is provided
        $newResume = $data['resume'] ?? $oldProfile['resume'] ?? '';
        
        // Update profile data
        $stmt = $pdo->prepare("
            UPDATE profile SET 
                name = ?, tagline = ?, bio = ?, email = ?, location = ?,
                github = ?, linkedin = ?, twitter = ?, image = ?, resume = ?
            WHERE id = ?
        ");
        $result = $stmt->execute([
            $data['name'], $data['tagline'], $data['bio'], $data['email'], $data['location'],
            $data['github'], $data['linkedin'], $data['twitter'], $newImage, $newResume, $data['id']
        ]);
        
        // If update successful and image changed, delete old image
        if ($result && $oldProfile && !empty($oldProfile['image']) && $oldProfile['image'] !== $newImage) {
            $oldImagePath = './' . $oldProfile['image'];
            if (file_exists($oldImagePath) && $oldImagePath !== './assets/images/Jithinimage.jpg') {
                unlink($oldImagePath);
            }
        }
        
        // If update successful and resume changed, delete old resume
        if ($result && $oldProfile && !empty($oldProfile['resume']) && $oldProfile['resume'] !== $newResume) {
            $oldResumePath = './' . $oldProfile['resume'];
            if (file_exists($oldResumePath)) {
                unlink($oldResumePath);
            }
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Error updating profile: " . $e->getMessage());
        return false;
    }
}

// Skills functions
function getSkills() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM skills ORDER BY percentage DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting skills: " . $e->getMessage());
        return [];
    }
}

function addSkill($name, $percentage) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO skills (name, percentage) VALUES (?, ?)");
        return $stmt->execute([$name, $percentage]);
    } catch (PDOException $e) {
        error_log("Error adding skill: " . $e->getMessage());
        return false;
    }
}

function updateSkill($id, $name, $percentage) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE skills SET name = ?, percentage = ? WHERE id = ?");
        return $stmt->execute([$name, $percentage, $id]);
    } catch (PDOException $e) {
        error_log("Error updating skill: " . $e->getMessage());
        return false;
    }
}

function deleteSkill($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Error deleting skill: " . $e->getMessage());
        return false;
    }
}

// Projects functions
function getProjects() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM projects ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting projects: " . $e->getMessage());
        return [];
    }
}

function getProject($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting project: " . $e->getMessage());
        return false;
    }
}

function addProject($data) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO projects (title, description, image, tags, github_link, live_link) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['title'], $data['description'], $data['image'], 
            $data['tags'], $data['github_link'], $data['live_link']
        ]);
    } catch (PDOException $e) {
        error_log("Error adding project: " . $e->getMessage());
        return false;
    }
}

function updateProject($id, $data) {
    try {
        $pdo = getDBConnection();
        
        // Get old image path before updating
        $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        $oldProject = $stmt->fetch();
        
        // Check if new image is provided
        $newImage = $data['image'] ?? $oldProject['image'] ?? '';
        
        // Update project data
        $stmt = $pdo->prepare("
            UPDATE projects SET 
                title = ?, description = ?, image = ?, tags = ?, 
                github_link = ?, live_link = ?
            WHERE id = ?
        ");
        $result = $stmt->execute([
            $data['title'], $data['description'], $newImage, 
            $data['tags'], $data['github_link'], $data['live_link'], $id
        ]);
        
        // If update successful and image changed, delete old image
        if ($result && $oldProject && !empty($oldProject['image']) && $oldProject['image'] !== $newImage) {
            $oldImagePath = './' . $oldProject['image'];
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Error updating project: " . $e->getMessage());
        return false;
    }
}

function deleteProject($id) {
    try {
        $pdo = getDBConnection();
        
        // Get image path before deleting
        $stmt = $pdo->prepare("SELECT image FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        $project = $stmt->fetch();
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        // If delete successful, remove image file
        if ($result && $project && !empty($project['image'])) {
            $imagePath = './' . $project['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Error deleting project: " . $e->getMessage());
        return false;
    }
}

// Blog functions
function getBlogPosts() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM blog ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting blog posts: " . $e->getMessage());
        return [];
    }
}

function getBlogPost($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM blog WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting blog post: " . $e->getMessage());
        return false;
    }
}

function addBlogPost($data) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO blog (title, content, image) VALUES (?, ?, ?)
        ");
        return $stmt->execute([$data['title'], $data['content'], $data['image']]);
    } catch (PDOException $e) {
        error_log("Error adding blog post: " . $e->getMessage());
        return false;
    }
}

function updateBlogPost($id, $data) {
    try {
        $pdo = getDBConnection();
        
        // Get old image path before updating
        $stmt = $pdo->prepare("SELECT image FROM blog WHERE id = ?");
        $stmt->execute([$id]);
        $oldBlog = $stmt->fetch();
        
        // Check if new image is provided
        $newImage = $data['image'] ?? $oldBlog['image'] ?? '';
        
        // Update blog data
        $stmt = $pdo->prepare("
            UPDATE blog SET title = ?, content = ?, image = ? WHERE id = ?
        ");
        $result = $stmt->execute([$data['title'], $data['content'], $newImage, $id]);
        
        // If update successful and image changed, delete old image
        if ($result && $oldBlog && !empty($oldBlog['image']) && $oldBlog['image'] !== $newImage) {
            $oldImagePath = './' . $oldBlog['image'];
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Error updating blog post: " . $e->getMessage());
        return false;
    }
}

function deleteBlogPost($id) {
    try {
        $pdo = getDBConnection();
        
        // Get image path before deleting
        $stmt = $pdo->prepare("SELECT image FROM blog WHERE id = ?");
        $stmt->execute([$id]);
        $blog = $stmt->fetch();
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM blog WHERE id = ?");
        $result = $stmt->execute([$id]);
        
        // If delete successful, remove image file
        if ($result && $blog && !empty($blog['image'])) {
            $imagePath = './' . $blog['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Error deleting blog post: " . $e->getMessage());
        return false;
    }
}

// Messages functions
function addMessage($name, $email, $message) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO messages (name, email, message) VALUES (?, ?, ?)
        ");
        return $stmt->execute([$name, $email, $message]);
    } catch (PDOException $e) {
        error_log("Error adding message: " . $e->getMessage());
        return false;
    }
}

function getMessage($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error getting message: " . $e->getMessage());
        return false;
    }
}

function deleteMessage($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Error deleting message: " . $e->getMessage());
        return false;
    }
}

function markMessageAsRead($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Error marking message as read: " . $e->getMessage());
        return false;
    }
}

function markMessageAsUnread($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE messages SET is_read = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Error marking message as unread: " . $e->getMessage());
        return false;
    }
}

function getMessages($limit = null) {
    try {
        $pdo = getDBConnection();
        $sql = "SELECT * FROM messages ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting messages: " . $e->getMessage());
        return [];
    }
}

function getRecentMessages($limit) {
    return getMessages($limit);
}

function getTotalMessages() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages");
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total messages: " . $e->getMessage());
        return 0;
    }
}

// Analytics functions
function trackVisit() {
    try {
        $pdo = getDBConnection();
        $data = json_encode([
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'page' => $_SERVER['REQUEST_URI'] ?? 'unknown'
        ]);
        $stmt = $pdo->prepare("INSERT INTO analytics (type, data) VALUES ('visit', ?)");
        return $stmt->execute([$data]);
    } catch (PDOException $e) {
        error_log("Error tracking visit: " . $e->getMessage());
        return false;
    }
}

function trackProjectClick($projectId) {
    try {
        $pdo = getDBConnection();
        $data = json_encode([
            'project_id' => $projectId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'timestamp' => date('Y-m-d H:i:s')
        ]);
        $stmt = $pdo->prepare("INSERT INTO analytics (type, data) VALUES ('project_click', ?)");
        return $stmt->execute([$data]);
    } catch (PDOException $e) {
        error_log("Error tracking project click: " . $e->getMessage());
        return false;
    }
}

// Image cleanup functions
function cleanupOrphanedImages() {
    try {
        $pdo = getDBConnection();
        $orphanedImages = [];
        
        // Define directories to check
        $directories = [
            'images' => __DIR__ . '/../assets/images/',
            'uploads' => __DIR__ . '/../assets/uploads/',
            'resume' => __DIR__ . '/../assets/resume/'
        ];
        
        foreach ($directories as $dirName => $dirPath) {
            if (is_dir($dirPath)) {
                $files = scandir($dirPath);
                foreach ($files as $file) {
                    if ($file !== '.' && $file !== '..' && $file !== 'Jithinimage.jpg' && $file !== 'README.md') {
                        $imagePath = 'assets/' . $dirName . '/' . $file;
                        
                        // Check if file is referenced in any table
                        $isReferenced = false;
                        
                        // Check image references
                        $tables = ['profile', 'projects', 'blog'];
                        foreach ($tables as $table) {
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table WHERE image = ?");
                            $stmt->execute([$imagePath]);
                            if ($stmt->fetchColumn() > 0) {
                                $isReferenced = true;
                                break;
                            }
                        }
                        
                        // Check resume references (only for resume folder)
                        if (!$isReferenced && $dirName === 'resume') {
                            $stmt = $pdo->prepare("SELECT COUNT(*) FROM profile WHERE resume = ?");
                            $stmt->execute([$imagePath]);
                            if ($stmt->fetchColumn() > 0) {
                                $isReferenced = true;
                            }
                        }
                        
                        if (!$isReferenced) {
                            $orphanedImages[] = $imagePath;
                        }
                    }
                }
            }
        }
        
        // Delete orphaned images
        foreach ($orphanedImages as $imagePath) {
            $fullPath = './' . $imagePath;
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
        
        return count($orphanedImages);
    } catch (Exception $e) {
        error_log("Error cleaning up orphaned images: " . $e->getMessage());
        return 0;
    }
}

function getAnalytics() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM analytics ORDER BY created_at DESC LIMIT 100");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting analytics: " . $e->getMessage());
        return [];
    }
}

function getRecentAnalytics($days) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM analytics 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            ORDER BY created_at DESC
        ");
        $stmt->execute([$days]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting recent analytics: " . $e->getMessage());
        return [];
    }
}

function getTotalVisitors() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM analytics WHERE type = 'visit'");
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total visitors: " . $e->getMessage());
        return 0;
    }
}

function getTotalProjects() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM projects");
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total projects: " . $e->getMessage());
        return 0;
    }
}

function getTotalBlogPosts() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM blog");
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total blog posts: " . $e->getMessage());
        return 0;
    }
}

function getTotalProjectClicks() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM analytics WHERE type = 'project_click'");
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total project clicks: " . $e->getMessage());
        return 0;
    }
}

function getDailyVisits($days = 30) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT DATE(created_at) as date, COUNT(*) as count 
            FROM analytics 
            WHERE type = 'visit' 
            AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY DATE(created_at)
            ORDER BY date
        ");
        $stmt->execute([$days]);
        $results = $stmt->fetchAll();
        
        $dailyVisits = [];
        foreach ($results as $result) {
            $dailyVisits[$result['date']] = $result['count'];
        }
        
        return $dailyVisits;
    } catch (PDOException $e) {
        error_log("Error getting daily visits: " . $e->getMessage());
        return [];
    }
}

function getProjectClicks() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT 
                JSON_EXTRACT(data, '$.project_id') as project_id,
                COUNT(*) as clicks
            FROM analytics 
            WHERE type = 'project_click'
            GROUP BY project_id
            ORDER BY clicks DESC
        ");
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        $projectClicks = [];
        foreach ($results as $result) {
            $projectName = getProjectNameById($result['project_id']);
            $projectClicks[$projectName] = $result['clicks'];
        }
        
        return $projectClicks;
    } catch (PDOException $e) {
        error_log("Error getting project clicks: " . $e->getMessage());
        return [];
    }
}

function getPageViews() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT 
                JSON_EXTRACT(data, '$.page') as page,
                COUNT(*) as views
            FROM analytics 
            WHERE type = 'visit'
            GROUP BY page
            ORDER BY views DESC
        ");
        $stmt->execute();
        $results = $stmt->fetchAll();
        
        $pageViews = [];
        foreach ($results as $result) {
            $pageName = basename($result['page']);
            if (empty($pageName)) $pageName = 'Home';
            $pageViews[$pageName] = $result['views'];
        }
        
        return $pageViews;
    } catch (PDOException $e) {
        error_log("Error getting page views: " . $e->getMessage());
        return [];
    }
}

function getProjectNameById($id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT title FROM projects WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result['title'] : 'Unknown Project';
    } catch (PDOException $e) {
        error_log("Error getting project name: " . $e->getMessage());
        return 'Unknown Project';
    }
}

function getVisitorLocation($data) {
    $dataArray = json_decode($data, true);
    return $dataArray['ip'] ?? 'Unknown Location';
}

function getProjectName($data) {
    $dataArray = json_decode($data, true);
    $projectId = $dataArray['project_id'] ?? null;
    return $projectId ? getProjectNameById($projectId) : 'Unknown Project';
}

// File upload functions
function uploadFile($file, $destination, $type = 'general') {
    // Determine upload folder based on type
    if ($type === 'profile') {
        $uploadDir = __DIR__ . '/../assets/images/';
        $returnPath = 'assets/images/';
    } elseif ($type === 'project' || $type === 'blog') {
        $uploadDir = __DIR__ . '/../assets/uploads/';
        $returnPath = 'assets/uploads/';
    } elseif ($type === 'resume') {
        $uploadDir = __DIR__ . '/../assets/resume/';
        $returnPath = 'assets/resume/';
    } else {
        $uploadDir = __DIR__ . '/../' . $destination;
        $returnPath = $destination;
    }
    
    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $uploadDir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $returnPath . $filename;
    }
    
    return false;
}

// Authentication functions
function authenticateAdmin($email, $password) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Authentication error: " . $e->getMessage());
        return false;
    }
}

// Secret key functions
function generateSecretKey() {
    $year = date('Y');
    $random = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    return "ADMIN-{$year}-KEY-{$random}";
}

function createSecretKey() {
    try {
        $pdo = getDBConnection();
        $keyValue = generateSecretKey();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+7 days'));
        
        $stmt = $pdo->prepare("INSERT INTO secret_keys (key_value, expires_at) VALUES (?, ?)");
        $result = $stmt->execute([$keyValue, $expiresAt]);
        
        if ($result) {
            return $keyValue;
        }
        return false;
    } catch (PDOException $e) {
        error_log("Error creating secret key: " . $e->getMessage());
        return false;
    }
}

function validateSecretKey($keyValue) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM secret_keys 
            WHERE key_value = ? AND is_active = 1 AND expires_at > NOW()
        ");
        $stmt->execute([$keyValue]);
        $key = $stmt->fetch();
        
        return $key ? true : false;
    } catch (PDOException $e) {
        error_log("Error validating secret key: " . $e->getMessage());
        return false;
    }
}

function getActiveSecretKeys() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM secret_keys 
            WHERE is_active = 1 AND expires_at > NOW()
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting secret keys: " . $e->getMessage());
        return [];
    }
}

function deactivateSecretKey($keyId) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE secret_keys SET is_active = 0 WHERE id = ?");
        return $stmt->execute([$keyId]);
    } catch (PDOException $e) {
        error_log("Error deactivating secret key: " . $e->getMessage());
        return false;
    }
}

function resetPassword($email, $newPassword) {
    try {
        $pdo = getDBConnection();
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        return $stmt->execute([$hashedPassword, $email]);
    } catch (PDOException $e) {
        error_log("Error resetting password: " . $e->getMessage());
        return false;
    }
}

// Utility functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Track visit on every page load
trackVisit();

?>


 


