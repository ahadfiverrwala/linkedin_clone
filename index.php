<?php
session_start();
include("db.php");
if (!isset($_SESSION['user_id'])) {
  echo "<script>alert('Please login first!');location.href='login.php';</script>";
  exit();
}
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Clone - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f3f2ef;
            color: #333;
            line-height: 1.6;
        }
        
        .navbar {
            background: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .nav-container {
            max-width: 1128px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 52px;
        }
        
        .nav-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logo {
            color: #0a66c2;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
        }
        
        .nav-links {
            display: flex;
            gap: 8px;
        }
        
        .nav-link {
            color: #666;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .nav-link:hover {
            background: #f3f2ef;
            color: #333;
        }
        
        .nav-link.active {
            color: #0a66c2;
            background: #e8f3ff;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 8px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        
        .user-menu:hover {
            background: #f3f2ef;
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: #0a66c2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        
        .logout-btn {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        
        .logout-btn:hover {
            background: #f3f2ef;
            color: #333;
        }
        
        .main-container {
            max-width: 1128px;
            margin: 0 auto;
            padding: 24px;
            display: grid;
            grid-template-columns: 1fr 2fr 1fr;
            gap: 24px;
        }
        
        .sidebar {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            height: fit-content;
        }
        
        .sidebar h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #333;
        }
        
        .profile-card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 24px;
        }
        
        .profile-avatar {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #0a66c2 0%, #0073b1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 24px;
            margin: 0 auto 16px;
        }
        
        .profile-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .profile-title {
            color: #666;
            font-size: 14px;
            margin-bottom: 16px;
        }
        
        .profile-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 20px;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-size: 18px;
            font-weight: 600;
            color: #0a66c2;
        }
        
        .stat-label {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }
        
        .content-area {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .welcome-section {
            margin-bottom: 32px;
        }
        
        .welcome-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .welcome-subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 24px;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        
        .action-card {
            background: #f8f9fa;
            border: 1px solid #e1e5e9;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .action-card:hover {
            border-color: #0a66c2;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .action-icon {
            font-size: 24px;
            margin-bottom: 12px;
        }
        
        .action-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .action-desc {
            font-size: 14px;
            color: #666;
        }
        
        .recent-activity {
            border-top: 1px solid #e1e5e9;
            padding-top: 24px;
        }
        
        .activity-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .activity-icon {
            width: 32px;
            height: 32px;
            background: #e8f3ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0a66c2;
            font-size: 14px;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-text {
            font-size: 14px;
            color: #333;
        }
        
        .activity-time {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }
        
        .right-sidebar {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            height: fit-content;
        }
        
        .news-section h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #333;
        }
        
        .news-item {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .news-title {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            margin-bottom: 4px;
        }
        
        .news-meta {
            font-size: 12px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .main-container {
                grid-template-columns: 1fr;
                gap: 16px;
                padding: 16px;
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <a href="index.php" class="logo">LinkedIn Clone</a>
                <div class="nav-links">
                    <a href="index.php" class="nav-link active">Home</a>
                    <a href="feed.php" class="nav-link">Feed</a>
                    <a href="network.php" class="nav-link">Network</a>
                    <a href="profile.php" class="nav-link">Profile</a>
                </div>
            </div>
            <div class="nav-right">
                <div class="user-menu">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <span><?php echo htmlspecialchars($user['name']); ?></span>
                </div>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <!-- Left Sidebar -->
        <div class="sidebar">
            <div class="profile-card">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <div class="profile-name"><?php echo htmlspecialchars($user['name']); ?></div>
                <div class="profile-title"><?php echo htmlspecialchars($user['job']); ?></div>
                <div class="profile-stats">
                    <div class="stat">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Connections</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Posts</div>
                    </div>
                </div>
            </div>
            
            <div>
                <h3>Quick Links</h3>
                <div style="margin-top: 12px;">
                    <a href="feed.php" style="display: block; padding: 8px 0; color: #0a66c2; text-decoration: none; font-size: 14px;">📝 Create Post</a>
                    <a href="network.php" style="display: block; padding: 8px 0; color: #0a66c2; text-decoration: none; font-size: 14px;">🔗 Find Connections</a>
                    <a href="profile.php" style="display: block; padding: 8px 0; color: #0a66c2; text-decoration: none; font-size: 14px;">👤 Edit Profile</a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content-area">
            <div class="welcome-section">
                <h1 class="welcome-title">Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p class="welcome-subtitle">Here's what's happening in your professional network today.</p>
            </div>

            <div class="quick-actions">
                <div class="action-card" onclick="window.location.href='feed.php'">
                    <div class="action-icon">📝</div>
                    <div class="action-title">Create Post</div>
                    <div class="action-desc">Share your thoughts and updates</div>
                </div>
                <div class="action-card" onclick="window.location.href='network.php'">
                    <div class="action-icon">🔗</div>
                    <div class="action-title">Find Connections</div>
                    <div class="action-desc">Grow your professional network</div>
                </div>
                <div class="action-card" onclick="window.location.href='profile.php'">
                    <div class="action-icon">👤</div>
                    <div class="action-title">Update Profile</div>
                    <div class="action-desc">Keep your profile current</div>
                </div>
            </div>

            <div class="recent-activity">
                <h2 class="activity-title">Recent Activity</h2>
                <div class="activity-item">
                    <div class="activity-icon">👋</div>
                    <div class="activity-content">
                        <div class="activity-text">Welcome to LinkedIn Clone!</div>
                        <div class="activity-time">Just now</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">📝</div>
                    <div class="activity-content">
                        <div class="activity-text">Create your first post to get started</div>
                        <div class="activity-time">1 minute ago</div>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon">🔗</div>
                    <div class="activity-content">
                        <div class="activity-text">Start building your professional network</div>
                        <div class="activity-time">2 minutes ago</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="right-sidebar">
            <div class="news-section">
                <h3>Professional Insights</h3>
                <div class="news-item">
                    <div class="news-title">Building Your Professional Brand</div>
                    <div class="news-meta">5 min read • Career Tips</div>
                </div>
                <div class="news-item">
                    <div class="news-title">Networking Best Practices</div>
                    <div class="news-meta">3 min read • Networking</div>
                </div>
                <div class="news-item">
                    <div class="news-title">Industry Trends 2024</div>
                    <div class="news-meta">7 min read • Industry News</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
