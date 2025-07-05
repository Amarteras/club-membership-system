<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Membership System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        p {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5a67d8;
        }
        .btn.secondary {
            background: #764ba2;
        }
        .btn.secondary:hover {
            background: #6b4193;
        }
        .links {
            margin-top: 20px;
        }
        .links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 10px;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏆 Club Membership System</h1>
        <p>Welcome to our premium club membership platform. Join today and enjoy exclusive access to our facilities and services.</p>
        
        <div>
            <a href="/login" class="btn">Login</a>
            <a href="/register" class="btn secondary">Register</a>
        </div>
        
        <div class="links">
            <a href="/dashboard">Dashboard</a>
            <a href="/admin">Admin</a>
            <a href="/test-frontend">Test API</a>
        </div>
        
        <p style="margin-top: 30px; font-size: 12px; color: #999;">
            Backend Status: <span style="color: #28a745;">✅ Online</span><br>
            Environment: {{ app()->environment() }}<br>
            Version: Laravel {{ app()->version() }}
        </p>
    </div>
</body>
</html>
