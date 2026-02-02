<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Application - CICD Pipeline</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            text-align: center;
        }
        h1 {
            color: #667eea;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            line-height: 1.6;
            margin: 15px 0;
        }
        .info-box {
            background: #f0f4ff;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .features {
            text-align: left;
            margin: 20px 0;
        }
        .features li {
            margin: 10px 0;
            color: #555;
        }
        .timestamp {
            color: #999;
            font-size: 0.9em;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 PHP Application - Live from CICD Pipeline</h1>
        
        <p>Welcome! This application is running successfully with automated CI/CD deployment.</p>
        
        <div class="info-box">
            <h2>Pipeline Status: ✅ Active</h2>
            <p>Application deployed and running on AWS ECS with:</p>
            <ul class="features">
                <li>✓ Docker containerization</li>
                <li>✓ Automated builds via CodeBuild</li>
                <li>✓ Image storage in ECR</li>
                <li>✓ Container orchestration on ECS</li>
                <li>✓ Load balancing via ALB</li>
            </ul>
        </div>
        
        <p><strong>Server Information:</strong></p>
        <div class="info-box">
            <p>PHP Version: <?php echo phpversion(); ?></p>
            <p>Server: <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            <p>Hostname: <?php echo gethostname(); ?></p>
        </div>
        
        <p>This application was deployed using GitHub → CodeBuild → ECR → ECS pipeline automation.</p>
        
        <div class="timestamp">
            Generated at: <?php echo date('Y-m-d H:i:s'); ?> UTC
        </div>
        <p>&copy; 2024 Your Company. All rights reserved from Manikandan.</p>
    </div>
</body>
</html>