<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$message = '';
$error = '';
$action = $_GET['action'] ?? 'list';
$messageId = $_GET['id'] ?? null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'delete':
                if (deleteMessage($_POST['message_id'])) {
                    $message = 'Message deleted successfully!';
                } else {
                    $error = 'Failed to delete message. Please try again.';
                }
                break;
                
            case 'mark_read':
                if (markMessageAsRead($_POST['message_id'])) {
                    $message = 'Message marked as read!';
                } else {
                    $error = 'Failed to mark message as read. Please try again.';
                }
                break;
                
            case 'mark_unread':
                if (markMessageAsUnread($_POST['message_id'])) {
                    $message = 'Message marked as unread!';
                } else {
                    $error = 'Failed to mark message as unread. Please try again.';
                }
                break;
        }
    }
}

// Get message data for viewing
$messageData = null;
if ($action === 'view' && $messageId) {
    $messageData = getMessage($messageId);
    if (!$messageData) {
        $error = 'Message not found.';
        $action = 'list';
    } else {
        // Mark as read when viewed
        markMessageAsRead($messageId);
    }
}

// Get all messages for listing
$messages = getMessages();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages Management - Admin Dashboard</title>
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
                <a href="skills.php" class="nav-item">
                    <i class="fas fa-code"></i>
                    <span>Skills</span>
                </a>
                <a href="blog.php" class="nav-item">
                    <i class="fas fa-blog"></i>
                    <span>Blog</span>
                </a>
                <a href="messages.php" class="nav-item active">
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
                    <?php if ($action === 'view'): ?>View Message
                    <?php else: ?>Messages Management<?php endif; ?>
                </h1>
                <div class="header-actions">
                    <?php if ($action === 'view'): ?>
                        <a href="messages.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Messages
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
                <!-- Messages List -->
                <div class="content-card">
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>From</th>
                                    <th>Email</th>
                                    <th>Message Preview</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($messages)): ?>
                                    <tr>
                                        <td colspan="6" class="no-data">No messages found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($messages as $msg): ?>
                                        <tr class="<?php echo isset($msg['is_read']) && $msg['is_read'] ? 'read' : 'unread'; ?>">
                                            <td>
                                                <span class="status-badge <?php echo isset($msg['is_read']) && $msg['is_read'] ? 'read' : 'unread'; ?>">
                                                    <?php echo isset($msg['is_read']) && $msg['is_read'] ? 'Read' : 'New'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
                                            </td>
                                            <td>
                                                <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" class="email-link">
                                                    <?php echo htmlspecialchars($msg['email']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <p class="message-preview"><?php echo htmlspecialchars(substr($msg['message'], 0, 100)) . '...'; ?></p>
                                            </td>
                                            <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="?action=view&id=<?php echo $msg['id']; ?>" class="btn btn-small btn-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php if (isset($msg['is_read']) && $msg['is_read']): ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="action" value="mark_unread">
                                                            <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                            <button type="submit" class="btn btn-small btn-secondary" title="Mark as unread">
                                                                <i class="fas fa-envelope"></i>
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <form method="POST" style="display: inline;">
                                                            <input type="hidden" name="action" value="mark_read">
                                                            <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                                            <button type="submit" class="btn btn-small btn-success" title="Mark as read">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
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
            <?php elseif ($action === 'view' && $messageData): ?>
                <!-- View Message -->
                <div class="content-card">
                    <div class="message-details">
                        <div class="message-header">
                            <div class="message-info">
                                <h2><?php echo htmlspecialchars($messageData['name']); ?></h2>
                                <p class="message-meta">
                                    <i class="fas fa-envelope"></i> 
                                    <a href="mailto:<?php echo htmlspecialchars($messageData['email']); ?>">
                                        <?php echo htmlspecialchars($messageData['email']); ?>
                                    </a>
                                    <span class="message-date">
                                        <i class="fas fa-clock"></i> 
                                        <?php echo date('F d, Y \a\t g:i A', strtotime($messageData['created_at'])); ?>
                                    </span>
                                </p>
                            </div>
                            <div class="message-actions">
                                <a href="mailto:<?php echo htmlspecialchars($messageData['email']); ?>" class="btn btn-primary">
                                    <i class="fas fa-reply"></i> Reply
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="message_id" value="<?php echo $messageData['id']; ?>">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="message-content">
                            <h3>Message:</h3>
                            <div class="message-text">
                                <?php echo nl2br(htmlspecialchars($messageData['message'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>
