<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Get dashboard data
$totalVisitors = getTotalVisitors();
$totalMessages = getTotalMessages();
$totalProjects = getTotalProjects();
$totalBlogPosts = getTotalBlogPosts();
$recentMessages = getRecentMessages(5);
$recentAnalytics = getRecentAnalytics(7);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portfolio</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            border-radius: 10px;
            padding: 20px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .secret-keys-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .secret-keys-table th,
        .secret-keys-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .secret-keys-table th {
            background: #f5f5f5;
            font-weight: 600;
        }

        .secret-keys-table code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }

        .btn-primary, .btn-danger {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #007cba;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>Admin Panel</h2>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item active">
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
               
                <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Dashboard</h1>
                <div class="header-actions">
                    <a href="../index.php" target="_blank" class="btn btn-secondary">
                        <i class="fas fa-external-link-alt"></i> View Site
                    </a>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($totalVisitors); ?></h3>
                        <p>Total Visitors</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($totalMessages); ?></h3>
                        <p>Messages</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($totalProjects); ?></h3>
                        <p>Projects</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-blog"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($totalBlogPosts); ?></h3>
                        <p>Blog Posts</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Recent Messages</h3>
                    <div class="recent-messages">
                        <?php if (empty($recentMessages)): ?>
                            <p class="no-data">No recent messages</p>
                        <?php else: ?>
                            <?php foreach ($recentMessages as $message): ?>
                                <div class="message-item">
                                    <div class="message-header">
                                        <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                        <span class="message-date"><?php echo date('M d, H:i', strtotime($message['created_at'])); ?></span>
                                    </div>
                                    <p class="message-preview"><?php echo htmlspecialchars(substr($message['message'], 0, 100)) . '...'; ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <a href="messages.php" class="view-all">View All Messages</a>
                </div>

                <div class="dashboard-card">
                    <h3>Quick Actions</h3>
                    <div class="quick-actions">
                        <a href="profile.php" class="quick-action">
                            <i class="fas fa-user-edit"></i>
                            <span>Edit Profile</span>
                        </a>
                        <a href="projects.php?action=add" class="quick-action">
                            <i class="fas fa-plus"></i>
                            <span>Add Project</span>
                        </a>
                        <a href="blog.php?action=add" class="quick-action">
                            <i class="fas fa-plus"></i>
                            <span>Add Blog Post</span>
                        </a>
                        <a href="skills.php" class="quick-action">
                            <i class="fas fa-code"></i>
                            <span>Manage Skills</span>
                        </a>
                        <a href="javascript:void(0)" onclick="cleanupImages()" class="quick-action">
                            <i class="fas fa-trash-alt"></i>
                            <span>Cleanup Images</span>
                        </a>
                        <a href="javascript:void(0)" onclick="showSecretKeys()" class="quick-action">
                            <i class="fas fa-key"></i>
                            <span>Secret Keys</span>
                        </a>
                        <a href="javascript:void(0)" onclick="showResetPassword()" class="quick-action">
                            <i class="fas fa-lock"></i>
                            <span>Reset Password</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        function cleanupImages() {
            if (confirm('This will remove all unused/orphaned images from the assets/images folder. Continue?')) {
                fetch('cleanup_images.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Cleanup completed! Removed ${data.count} orphaned images.`);
                    } else {
                        alert('Error during cleanup: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
            }
        }

        function showSecretKeys() {
            fetch('secret_keys_api.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        let html = '<h3>Active Secret Keys</h3><table class="secret-keys-table"><tr><th>Key</th><th>Created</th><th>Expires</th><th>Action</th></tr>';
                        data.keys.forEach(key => {
                            const created = new Date(key.created_at).toLocaleString();
                            const expires = new Date(key.expires_at).toLocaleString();
                            html += `<tr>
                                <td><code>${key.key_value}</code></td>
                                <td>${created}</td>
                                <td>${expires}</td>
                                <td><button onclick="deactivateKey(${key.id})" class="btn-danger">Deactivate</button></td>
                            </tr>`;
                        });
                        html += '</table><button onclick="createNewKey()" class="btn-primary">Create New Key</button>';
                        showModal('Secret Keys Management', html);
                    } else {
                        alert('Error loading secret keys: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
        }

        function showResetPassword() {
            const html = `
                <h3>Reset Admin Password</h3>
                <form id="resetPasswordForm">
                    <div class="form-group">
                        <label>New Password:</label>
                        <input type="password" id="newPassword" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password:</label>
                        <input type="password" id="confirmPassword" required>
                    </div>
                    <button type="submit" class="btn-primary">Reset Password</button>
                </form>
            `;
            showModal('Reset Password', html);
            
            document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                
                if (newPassword !== confirmPassword) {
                    alert('Passwords do not match!');
                    return;
                }
                
                if (newPassword.length < 6) {
                    alert('Password must be at least 6 characters long!');
                    return;
                }
                
                fetch('reset_password.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `new_password=${encodeURIComponent(newPassword)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Password reset successfully!');
                        closeModal();
                    } else {
                        alert('Error resetting password: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
            });
        }

        function createNewKey() {
            fetch('secret_keys_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=create'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('New secret key created: ' + data.key);
                    showSecretKeys(); // Refresh the list
                } else {
                    alert('Error creating secret key: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error: ' + error);
            });
        }

        function deactivateKey(keyId) {
            if (confirm('Are you sure you want to deactivate this secret key?')) {
                fetch('secret_keys_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=deactivate&key_id=${keyId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Secret key deactivated successfully!');
                        showSecretKeys(); // Refresh the list
                    } else {
                        alert('Error deactivating secret key: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error: ' + error);
                });
            }
        }

        function showModal(title, content) {
            const modal = document.createElement('div');
            modal.className = 'modal-overlay';
            modal.innerHTML = `
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>${title}</h2>
                        <button onclick="closeModal()" class="close-btn">&times;</button>
                    </div>
                    <div class="modal-body">
                        ${content}
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeModal() {
            const modal = document.querySelector('.modal-overlay');
            if (modal) {
                modal.remove();
            }
        }
    </script>
</body>
</html>
