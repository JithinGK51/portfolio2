<?php
require_once '../config/database.php';
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../includes/functions.php';

$message = '';
$error = '';
$action = $_GET['action'] ?? 'list';
$skillId = $_GET['id'] ?? null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = sanitizeInput($_POST['name']);
                $percentage = (int)$_POST['percentage'];
                
                if (empty($name)) {
                    $error = 'Skill name is required.';
                } elseif ($percentage < 0 || $percentage > 100) {
                    $error = 'Percentage must be between 0 and 100.';
                } else {
                    if (addSkill($name, $percentage)) {
                        $message = 'Skill added successfully!';
                        $action = 'list';
                    } else {
                        $error = 'Failed to add skill. Please try again.';
                    }
                }
                break;
                
            case 'edit':
                $name = sanitizeInput($_POST['name']);
                $percentage = (int)$_POST['percentage'];
                
                if (empty($name)) {
                    $error = 'Skill name is required.';
                } elseif ($percentage < 0 || $percentage > 100) {
                    $error = 'Percentage must be between 0 and 100.';
                } else {
                    if (updateSkill($skillId, $name, $percentage)) {
                        $message = 'Skill updated successfully!';
                        $action = 'list';
                    } else {
                        $error = 'Failed to update skill. Please try again.';
                    }
                }
                break;
                
            case 'delete':
                if (deleteSkill($_POST['skill_id'])) {
                    $message = 'Skill deleted successfully!';
                } else {
                    $error = 'Failed to delete skill. Please try again.';
                }
                break;
        }
    }
}

// Get skill data for editing
$skill = null;
if ($action === 'edit' && $skillId) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$skillId]);
    $skill = $stmt->fetch();
    
    if (!$skill) {
        $error = 'Skill not found.';
        $action = 'list';
    }
}

// Get all skills for listing
$skills = getSkills();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills Management - Admin Dashboard</title>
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
                <a href="profile.php" class="nav-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
                <a href="projects.php" class="nav-item">
                    <i class="fas fa-project-diagram"></i>
                    <span>Projects</span>
                </a>
                <a href="skills.php" class="nav-item active">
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
                <h1>
                    <?php if ($action === 'add'): ?>Add New Skill
                    <?php elseif ($action === 'edit'): ?>Edit Skill
                    <?php else: ?>Skills Management<?php endif; ?>
                </h1>
                <div class="header-actions">
                    <?php if ($action === 'list'): ?>
                        <a href="?action=add" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Skill
                        </a>
                    <?php else: ?>
                        <a href="skills.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Skills
                        </a>
                    <?php endif; ?>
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

            <?php if ($action === 'list'): ?>
                <!-- Skills List -->
                <div class="content-card">
                    <div class="skills-grid">
                        <?php if (empty($skills)): ?>
                            <div class="no-data">
                                <p>No skills found. <a href="?action=add">Add your first skill</a></p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($skills as $skillItem): ?>
                                <div class="skill-card">
                                    <div class="skill-header">
                                        <h3><?php echo htmlspecialchars($skillItem['name']); ?></h3>
                                        <div class="skill-actions">
                                            <a href="?action=edit&id=<?php echo $skillItem['id']; ?>" class="btn btn-small btn-secondary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this skill?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="skill_id" value="<?php echo $skillItem['id']; ?>">
                                                <button type="submit" class="btn btn-small btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="skill-progress">
                                        <div class="progress-bar">
                                            <div class="progress-fill" style="width: <?php echo $skillItem['percentage']; ?>%"></div>
                                        </div>
                                        <span class="percentage"><?php echo $skillItem['percentage']; ?>%</span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Add/Edit Skill Form -->
                <div class="content-card">
                    <form method="POST" class="skill-form">
                        <input type="hidden" name="action" value="<?php echo $action; ?>">
                        
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Skill Name *</label>
                                <input type="text" id="name" name="name" value="<?php echo $skill ? htmlspecialchars($skill['name']) : ''; ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="percentage">Proficiency Level *</label>
                                <div class="percentage-input">
                                    <input type="range" id="percentage" name="percentage" min="0" max="100" value="<?php echo $skill ? $skill['percentage'] : 50; ?>" class="range-slider">
                                    <span class="range-value"><?php echo $skill ? $skill['percentage'] : 50; ?>%</span>
                                </div>
                                <small>Drag the slider to set your proficiency level (0-100%)</small>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> 
                                <?php echo $action === 'add' ? 'Add Skill' : 'Update Skill'; ?>
                            </button>
                            <a href="skills.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        // Update percentage display when slider changes
        document.addEventListener('DOMContentLoaded', function() {
            const rangeSlider = document.getElementById('percentage');
            const rangeValue = document.querySelector('.range-value');
            
            if (rangeSlider && rangeValue) {
                rangeSlider.addEventListener('input', function() {
                    rangeValue.textContent = this.value + '%';
                });
            }
        });
    </script>
</body>
</html>
