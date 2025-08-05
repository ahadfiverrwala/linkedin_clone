<?php
include("db.php");
session_start();
if (!isset($_SESSION['user_id'])) {
  echo "<script>alert('Please login first!');location.href='login.php';</script>";
  exit();
}
$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id='$user_id'")->fetch_assoc();
$feed = $conn->query("SELECT posts.*, users.name FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed | LinkedIn Clone</title>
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
            max-width: 600px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .post-form {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 24px;
        }
        
        .post-form-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        
        .post-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #0a66c2 0%, #0073b1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }
        
        .post-form-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .post-textarea {
            width: 100%;
            min-height: 120px;
            padding: 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 16px;
            font-family: inherit;
            resize: vertical;
            transition: all 0.3s ease;
            background: #fafafa;
        }
        
        .post-textarea:focus {
            outline: none;
            border-color: #0a66c2;
            background: white;
            box-shadow: 0 0 0 3px rgba(10, 102, 194, 0.1);
        }
        
        .post-form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
        }
        
        .post-actions {
            display: flex;
            gap: 12px;
        }
        
        .post-action {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 6px;
            color: #666;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .post-action:hover {
            background: #f3f2ef;
            color: #333;
        }
        
        .post-btn {
            background: linear-gradient(135deg, #0a66c2 0%, #0073b1 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .post-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(10, 102, 194, 0.3);
        }
        
        .post-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .feed-posts {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .post-card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
        }
        
        .post-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .post-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        
        .post-author-avatar {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #0a66c2 0%, #0073b1 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }
        
        .post-author-info {
            flex: 1;
        }
        
        .post-author-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 2px;
        }
        
        .post-time {
            font-size: 14px;
            color: #666;
        }
        
        .post-content {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
            margin-bottom: 16px;
        }
        
        .post-actions-bar {
            display: flex;
            justify-content: space-around;
            border-top: 1px solid #f0f0f0;
            padding-top: 16px;
        }
        
        .post-action-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border: none;
            background: none;
            color: #666;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        
        .post-action-btn:hover {
            background: #f3f2ef;
            color: #333;
        }
        
        .empty-feed {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-feed-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }
        
        .empty-feed-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .empty-feed-text {
            font-size: 16px;
            margin-bottom: 24px;
        }
        
        @media (max-width: 768px) {
            .main-container {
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
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="feed.php" class="nav-link active">Feed</a>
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
        <div class="post-form">
            <form method="POST" action="create_post.php">
                <div class="post-form-header">
                    <div class="post-avatar">
                        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                    </div>
                    <div class="post-form-title">Start a post</div>
                </div>
                
                <textarea 
                    name="content" 
                    class="post-textarea" 
                    placeholder="What do you want to talk about?" 
                    required
                ></textarea>
                
                <div class="post-form-footer">
                    <div class="post-actions">
                        <div class="post-action">
                            📷 Photo
                        </div>
                        <div class="post-action">
                            🎥 Video
                        </div>
                        <div class="post-action">
                            📄 Article
                        </div>
                    </div>
                    <button type="submit" class="post-btn">Post</button>
                </div>
            </form>
        </div>

        <div class="feed-posts">
            <?php if ($feed->num_rows > 0): ?>
                <?php while($post = $feed->fetch_assoc()): ?>
                    <div class="post-card">
                        <div class="post-header">
                            <div class="post-author-avatar">
                                <?php echo strtoupper(substr($post['name'], 0, 1)); ?>
                            </div>
                            <div class="post-author-info">
                                <div class="post-author-name"><?php echo htmlspecialchars($post['name']); ?></div>
                                <div class="post-time"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></div>
                            </div>
                        </div>
                        
                        <div class="post-content">
                            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                        </div>
                        
                        <div class="post-actions-bar">
                            <button class="post-action-btn">
                                👍 Like
                            </button>
                            <button class="post-action-btn">
                                💬 Comment
                            </button>
                            <button class="post-action-btn">
                                🔄 Repost
                            </button>
                            <button class="post-action-btn">
                                📤 Send
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-feed">
                    <div class="empty-feed-icon">📝</div>
                    <div class="empty-feed-title">No posts yet</div>
                    <div class="empty-feed-text">Be the first to share something with your network!</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>