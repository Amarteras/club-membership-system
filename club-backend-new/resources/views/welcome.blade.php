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
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            text-align: center;
            padding: 2rem;
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        .links {
            margin-top: 2rem;
        }
        .links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 2px solid white;
            border-radius: 5px;
            margin: 0 0.5rem;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .links a:hover {
            background: white;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Club Membership System</h1>
        <p>Welcome to our club management platform</p>
        <p>Backend API is running successfully!</p>
        
        <div class="links">
            <a href="/api/memberships">View Memberships API</a>
            <a href="/api/users">View Users API</a>
        </div>
        
        <div style="margin-top: 2rem;">
            <small>Environment: {{ app()->environment() }}</small><br>
            <small>Laravel Version: {{ app()->version() }}</small>
        </div>
    </div>
</body>
</html>
