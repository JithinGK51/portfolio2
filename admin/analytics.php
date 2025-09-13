<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// Get analytics data
$totalVisitors = getTotalVisitors();
$totalProjectClicks = getTotalProjectClicks();
$recentAnalytics = getRecentAnalytics(30); // Last 30 days
$dailyVisits = getDailyVisits(30);
$projectClicks = getProjectClicks();
$pageViews = getPageViews();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js for charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a href="messages.php" class="nav-item">
                    <i class="fas fa-envelope"></i>
                    <span>Messages</span>
                </a>
                <a href="analytics.php" class="nav-item active">
                    <i class="fas fa-chart-bar"></i>
                    <span>Analytics</span>
                </a>
                            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Analytics Dashboard</h1>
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
                        <i class="fas fa-mouse-pointer"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format($totalProjectClicks); ?></h3>
                        <p>Project Clicks</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format(count($pageViews)); ?></h3>
                        <p>Page Views</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo number_format(count($recentAnalytics)); ?></h3>
                        <p>Recent Activities</p>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="dashboard-grid">
                <!-- Visitor Trends Chart -->
                <div class="dashboard-card">
                    <h3>Visitor Trends (Last 30 Days)</h3>
                    <div class="chart-container">
                        <canvas id="visitorChart"></canvas>
                    </div>
                </div>

                <!-- Project Clicks Chart -->
                <div class="dashboard-card">
                    <h3>Project Click Distribution</h3>
                    <div class="chart-container">
                        <canvas id="projectChart"></canvas>
                    </div>
                </div>

                <!-- Page Views Chart -->
                <div class="dashboard-card">
                    <h3>Page Views</h3>
                    <div class="chart-container">
                        <canvas id="pageViewsChart"></canvas>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="dashboard-card">
                    <h3>Recent Activity</h3>
                    <div class="activity-list">
                        <?php if (empty($recentAnalytics)): ?>
                            <p class="no-data">No recent activity</p>
                        <?php else: ?>
                            <?php foreach (array_slice($recentAnalytics, 0, 10) as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <?php if ($activity['type'] === 'visit'): ?>
                                            <i class="fas fa-user text-primary"></i>
                                        <?php elseif ($activity['type'] === 'project_click'): ?>
                                            <i class="fas fa-mouse-pointer text-success"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">
                                            <?php if ($activity['type'] === 'visit'): ?>
                                                New visitor from <?php echo getVisitorLocation($activity['data']); ?>
                                            <?php elseif ($activity['type'] === 'project_click'): ?>
                                                Project clicked: <?php echo getProjectName($activity['data']); ?>
                                            <?php endif; ?>
                                        </p>
                                        <span class="activity-time"><?php echo date('M d, H:i', strtotime($activity['created_at'])); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        // Visitor Trends Chart
        const visitorCtx = document.getElementById('visitorChart').getContext('2d');
        new Chart(visitorCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_keys($dailyVisits)); ?>,
                datasets: [{
                    label: 'Daily Visitors',
                    data: <?php echo json_encode(array_values($dailyVisits)); ?>,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Project Clicks Chart
        const projectCtx = document.getElementById('projectChart').getContext('2d');
        new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($projectClicks)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($projectClicks)); ?>,
                    backgroundColor: [
                        '#3B82F6',
                        '#10B981',
                        '#F59E0B',
                        '#EF4444',
                        '#8B5CF6',
                        '#06B6D4'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Page Views Chart
        const pageViewsCtx = document.getElementById('pageViewsChart').getContext('2d');
        new Chart(pageViewsCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($pageViews)); ?>,
                datasets: [{
                    label: 'Page Views',
                    data: <?php echo json_encode(array_values($pageViews)); ?>,
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
