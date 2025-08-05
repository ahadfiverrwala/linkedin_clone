<?php include("db.php"); ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $job = $_POST['job'];
    $experience = $_POST['experience'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, job, experience) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $password, $job, $experience);
    $stmt->execute();
    echo "<script>alert('Account created successfully! Please login.'); window.location.href='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join LinkedIn Clone - Start Your Professional Journey</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Animated background elements */
        body::before,
        body::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }
        
        body::before {
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }
        
        body::after {
            bottom: -150px;
            right: -150px;
            animation-delay: 3s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        .signup-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 550px;
            position: relative;
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            background: linear-gradient(135deg, #0a66c2 0%, #0073b1 50%, #004182 100%);
            padding: 50px 40px 40px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        .header h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 12px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .header p {
            font-size: 18px;
            opacity: 0.95;
            font-weight: 300;
            line-height: 1.5;
        }
        
        .form-container {
            padding: 50px 40px;
            position: relative;
        }
        
        .form-group {
            margin-bottom: 28px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fafbfc;
            font-family: inherit;
            position: relative;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0a66c2;
            background: white;
            box-shadow: 0 0 0 4px rgba(10, 102, 194, 0.1);
            transform: translateY(-2px);
        }
        
        .form-group input:hover,
        .form-group textarea:hover {
            border-color: #0a66c2;
            background: white;
        }
        
        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #0a66c2 0%, #0073b1 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(10, 102, 194, 0.4);
        }
        
        .submit-btn:active {
            transform: translateY(-1px);
        }
        
        .divider {
            text-align: center;
            margin: 40px 0;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #e1e5e9, transparent);
        }
        
        .divider span {
            background: rgba(255, 255, 255, 0.95);
            padding: 0 25px;
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }
        
        .login-link {
            text-align: center;
            margin-top: 30px;
        }
        
        .login-link a {
            color: #0a66c2;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            padding: 10px 20px;
            border-radius: 8px;
            border: 2px solid transparent;
        }
        
        .login-link a:hover {
            color: #0073b1;
            background: rgba(10, 102, 194, 0.1);
            border-color: #0a66c2;
        }
        
        .benefits {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            padding: 30px 40px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-top: 1px solid #e1e5e9;
        }
        
        .benefit {
            text-align: center;
            color: #666;
            font-size: 13px;
            transition: all 0.3s ease;
            padding: 15px;
            border-radius: 12px;
        }
        
        .benefit:hover {
            transform: translateY(-5px);
            background: white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .benefit-icon {
            font-size: 32px;
            margin-bottom: 12px;
            display: block;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        .benefit:nth-child(2) .benefit-icon {
            animation-delay: 0.2s;
        }
        
        .benefit:nth-child(3) .benefit-icon {
            animation-delay: 0.4s;
        }
        
        .benefit-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 6px;
            font-size: 14px;
        }
        
        .progress-bar {
            position: absolute;
            top: 0;
            left: 0;
            height: 4px;
            background: linear-gradient(90deg, #0a66c2, #0073b1, #004182);
            width: 0%;
            transition: width 0.3s ease;
        }
        
        .form-container:hover .progress-bar {
            width: 100%;
        }
        
        .floating-shapes {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            background: rgba(10, 102, 194, 0.1);
            border-radius: 50%;
            animation: float-shape 8s ease-in-out infinite;
        }
        
        .shape:nth-child(1) {
            width: 20px;
            height: 20px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .shape:nth-child(2) {
            width: 15px;
            height: 15px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .shape:nth-child(3) {
            width: 25px;
            height: 25px;
            bottom: 30%;
            left: 20%;
            animation-delay: 4s;
        }
        
        @keyframes float-shape {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.3; }
            50% { transform: translateY(-15px) rotate(180deg); opacity: 0.8; }
        }
        
        @media (max-width: 768px) {
            .signup-container {
                margin: 10px;
                max-width: 100%;
            }
            
            .header, .form-container {
                padding: 30px 25px;
            }
            
            .benefits {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 25px;
            }
            
            .header h1 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="signup-container">
        <div class="progress-bar"></div>
        <div class="floating-shapes">
            <div class="shape"></div>
            <div class="shape"></div>
            <div class="shape"></div>
        </div>
        
        <div class="header">
            <div class="header-content">
                <h1>🚀 Join LinkedIn Clone</h1>
                <p>Build your professional network, discover opportunities, and accelerate your career growth</p>
            </div>
        </div>
        
        <div class="form-container">
            <form method="post">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your professional email" required>
                </div>
                
                <div class="form-group">
                    <label for="job">Job Title</label>
                    <input type="text" id="job" name="job" placeholder="e.g., Software Engineer, Marketing Manager" required>
                </div>
                
                <div class="form-group">
                    <label for="experience">Work Experience</label>
                    <textarea id="experience" name="experience" placeholder="Describe your work experience, skills, achievements, and what makes you unique..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a strong, secure password" required>
                </div>
                
                <button type="submit" class="submit-btn">✨ Create My Professional Account</button>
            </form>
            
            <div class="divider">
                <span>or</span>
            </div>
            
            <div class="login-link">
                <p>Already have an account? <a href="login.php">Sign in here</a></p>
            </div>
        </div>
        
        <div class="benefits">
            <div class="benefit">
                <span class="benefit-icon">🔗</span>
                <div class="benefit-title">Network</div>
                <div>Connect with professionals worldwide</div>
            </div>
            <div class="benefit">
                <span class="benefit-icon">💼</span>
                <div class="benefit-title">Opportunities</div>
                <div>Discover your next career move</div>
            </div>
            <div class="benefit">
                <span class="benefit-icon">📈</span>
                <div class="benefit-title">Growth</div>
                <div>Learn and develop new skills</div>
            </div>
        </div>
    </div>
</body>
</html>
