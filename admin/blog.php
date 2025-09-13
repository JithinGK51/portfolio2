<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$message = '';
$error = '';
$action = $_GET['action'] ?? 'list';
$blogId = $_GET['id'] ?? null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
            case 'edit':
                $blogData = [
                    'title' => sanitizeInput($_POST['title']),
                    'content' => $_POST['content'] // Don't sanitize HTML content for rich text
                ];
                
                // Handle image upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadedImage = uploadFile($_FILES['image'], 'assets/uploads', 'blog');
                    if ($uploadedImage) {
                        $blogData['image'] = $uploadedImage;
                    } else {
                        $error = 'Failed to upload image. Please try again.';
                    }
                }
                
                if (empty($error)) {
                    if ($_POST['action'] === 'add') {
                        if (addBlogPost($blogData)) {
                            $message = 'Blog post added successfully!';
                            $action = 'list';
                        } else {
                            $error = 'Failed to add blog post. Please try again.';
                        }
                    } else {
                        if (updateBlogPost($blogId, $blogData)) {
                            $message = 'Blog post updated successfully!';
                            $action = 'list';
                        } else {
                            $error = 'Failed to update blog post. Please try again.';
                        }
                    }
                }
                break;
                
            case 'delete':
                if (deleteBlogPost($_POST['blog_id'])) {
                    $message = 'Blog post deleted successfully!';
                } else {
                    $error = 'Failed to delete blog post. Please try again.';
                }
                break;
        }
    }
}

// Get blog post data for editing
$blog = null;
if ($action === 'edit' && $blogId) {
    $blog = getBlogPost($blogId);
    if (!$blog) {
        $error = 'Blog post not found.';
        $action = 'list';
    }
}

// Get all blog posts for listing
$blogPosts = getBlogPosts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Management - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- TinyMCE Rich Text Editor -->
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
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
                <a href="skills.php" class="nav-item">
                    <i class="fas fa-code"></i>
                    <span>Skills</span>
                </a>
                <a href="blog.php" class="nav-item active">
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
                    <?php if ($action === 'add'): ?>Add New Blog Post
                    <?php elseif ($action === 'edit'): ?>Edit Blog Post
                    <?php else: ?>Blog Management<?php endif; ?>
                </h1>
                <div class="header-actions">
                    <?php if ($action === 'list'): ?>
                        <a href="?action=add" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Blog Post
                        </a>
                    <?php else: ?>
                        <a href="blog.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Blog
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
                <!-- Blog Posts List -->
                <div class="content-card">
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Content Preview</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($blogPosts)): ?>
                                    <tr>
                                        <td colspan="5" class="no-data">No blog posts found. <a href="?action=add">Add your first blog post</a></td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($blogPosts as $post): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($post['image'])): ?>
                                                    <img src="../<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-thumbnail">
                                                <?php else: ?>
                                                    <div class="no-image">No Image</div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($post['title']); ?></strong>
                                            </td>
                                            <td>
                                                <p class="content-preview"><?php echo htmlspecialchars(substr(strip_tags($post['content']), 0, 150)) . '...'; ?></p>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="?action=edit&id=<?php echo $post['id']; ?>" class="btn btn-small btn-secondary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this blog post?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="blog_id" value="<?php echo $post['id']; ?>">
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
                <!-- Add/Edit Blog Post Form -->
                <div class="content-card">
                    <form method="POST" enctype="multipart/form-data" class="blog-form">
                        <input type="hidden" name="action" value="<?php echo $action; ?>">
                        
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="title">Blog Post Title *</label>
                                <input type="text" id="title" name="title" value="<?php echo $blog ? htmlspecialchars($blog['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="content">Content *</label>
                                <textarea id="content" name="content" rows="15" required><?php echo $blog ? $blog['content'] : ''; ?></textarea>
                                <small>Use the rich text editor above to format your content with HTML, links, and styling.</small>
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="image">Featured Image</label>
                                <input type="file" id="image" name="image" accept="image/*">
                                <?php if ($blog && !empty($blog['image'])): ?>
                                    <div class="current-file">
                                        <p>Current: <?php echo basename($blog['image']); ?></p>
                                        <img src="../<?php echo htmlspecialchars($blog['image']); ?>" alt="Current blog image" style="max-width: 200px; height: auto;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> 
                                <?php echo $action === 'add' ? 'Add Blog Post' : 'Update Blog Post'; ?>
                            </button>
                            <a href="blog.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        // Initialize TinyMCE Rich Text Editor
        tinymce.init({
            selector: '#content',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage tinycomments tableofcontents footnotes mergetags autocorrect typography inlinecss',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            mergetags_list: [
                { value: 'First.Name', title: 'First Name' },
                { value: 'Email', title: 'Email' },
            ],
            height: 400,
            menubar: false,
            branding: false,
            promotion: false
        });
    </script>
</body>
</html>
