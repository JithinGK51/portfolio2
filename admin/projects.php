<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$message = '';
$error = '';
$action = $_GET['action'] ?? 'list';
$projectId = $_GET['id'] ?? null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
            case 'edit':
                $projectData = [
                    'title' => sanitizeInput($_POST['title']),
                    'description' => sanitizeInput($_POST['description']),
                    'tags' => sanitizeInput($_POST['tags']),
                    'github_link' => sanitizeInput($_POST['github_link']),
                    'live_link' => sanitizeInput($_POST['live_link'])
                ];
                
                // Handle image upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadedImage = uploadFile($_FILES['image'], 'assets/uploads', 'project');
                    if ($uploadedImage) {
                        $projectData['image'] = $uploadedImage;
                    } else {
                        $error = 'Failed to upload image. Please try again.';
                    }
                }
                
                if (empty($error)) {
                    if ($_POST['action'] === 'add') {
                        if (addProject($projectData)) {
                            $message = 'Project added successfully!';
                            $action = 'list';
                        } else {
                            $error = 'Failed to add project. Please try again.';
                        }
                    } else {
                        if (updateProject($projectId, $projectData)) {
                            $message = 'Project updated successfully!';
                            $action = 'list';
                        } else {
                            $error = 'Failed to update project. Please try again.';
                        }
                    }
                }
                break;
                
            case 'delete':
                if (deleteProject($_POST['project_id'])) {
                    $message = 'Project deleted successfully!';
                } else {
                    $error = 'Failed to delete project. Please try again.';
                }
                break;
        }
    }
}

// Get project data for editing
$project = null;
if ($action === 'edit' && $projectId) {
    $project = getProject($projectId);
    if (!$project) {
        $error = 'Project not found.';
        $action = 'list';
    }
}

// Get all projects for listing
$projects = getProjects();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects Management - Admin Dashboard</title>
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
                <a href="projects.php" class="nav-item active">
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
                <h1>
                    <?php if ($action === 'add'): ?>Add New Project
                    <?php elseif ($action === 'edit'): ?>Edit Project
                    <?php else: ?>Projects Management<?php endif; ?>
                </h1>
                <div class="header-actions">
                    <?php if ($action === 'list'): ?>
                        <a href="?action=add" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Project
                        </a>
                    <?php else: ?>
                        <a href="projects.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Projects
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
                <!-- Projects List -->
                <div class="content-card">
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Tags</th>
                                    <th>Links</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($projects)): ?>
                                    <tr>
                                        <td colspan="6" class="no-data">No projects found. <a href="?action=add">Add your first project</a></td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($projects as $proj): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($proj['image'])): ?>
                                                    <img src="../<?php echo htmlspecialchars($proj['image']); ?>" alt="<?php echo htmlspecialchars($proj['title']); ?>" class="project-thumbnail">
                                                <?php else: ?>
                                                    <div class="no-image">No Image</div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($proj['title']); ?></strong>
                                                <p class="project-description"><?php echo htmlspecialchars(substr($proj['description'], 0, 100)) . '...'; ?></p>
                                            </td>
                                            <td>
                                                <div class="tags">
                                                    <?php 
                                                    $tags = explode(',', $proj['tags']);
                                                    foreach ($tags as $tag): ?>
                                                        <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="project-links">
                                                    <?php if (!empty($proj['github_link'])): ?>
                                                        <a href="<?php echo $proj['github_link']; ?>" target="_blank" class="link-icon">
                                                            <i class="fab fa-github"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (!empty($proj['live_link'])): ?>
                                                        <a href="<?php echo $proj['live_link']; ?>" target="_blank" class="link-icon">
                                                            <i class="fas fa-external-link-alt"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($proj['created_at'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="?action=edit&id=<?php echo $proj['id']; ?>" class="btn btn-small btn-secondary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this project?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="project_id" value="<?php echo $proj['id']; ?>">
                                                        <button type="submit" class="btn btn-small btn-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <!-- Add/Edit Project Form -->
                <div class="content-card">
                    <form method="POST" enctype="multipart/form-data" class="project-form">
                        <input type="hidden" name="action" value="<?php echo $action; ?>">
                        
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="title">Project Title *</label>
                                <input type="text" id="title" name="title" value="<?php echo $project ? htmlspecialchars($project['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="description">Project Description *</label>
                                <textarea id="description" name="description" rows="6" required><?php echo $project ? htmlspecialchars($project['description']) : ''; ?></textarea>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="tags">Tags (comma-separated)</label>
                                <input type="text" id="tags" name="tags" value="<?php echo $project ? htmlspecialchars($project['tags']) : ''; ?>" placeholder="HTML, CSS, JavaScript, PHP">
                            </div>
                            
                            <div class="form-group">
                                <label for="github_link">GitHub Repository</label>
                                <input type="url" id="github_link" name="github_link" value="<?php echo $project ? htmlspecialchars($project['github_link']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="live_link">Live Demo Link</label>
                                <input type="url" id="live_link" name="live_link" value="<?php echo $project ? htmlspecialchars($project['live_link']) : ''; ?>">
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="image">Project Image</label>
                                <input type="file" id="image" name="image" accept="image/*">
                                <?php if ($project && !empty($project['image'])): ?>
                                    <div class="current-file">
                                        <p>Current: <?php echo basename($project['image']); ?></p>
                                        <img src="../<?php echo htmlspecialchars($project['image']); ?>" alt="Current project image" style="max-width: 200px; height: auto;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> 
                                <?php echo $action === 'add' ? 'Add Project' : 'Update Project'; ?>
                            </button>
                            <a href="projects.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
