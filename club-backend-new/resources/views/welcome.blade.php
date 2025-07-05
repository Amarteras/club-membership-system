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
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            text-align: center;
            background: rgba(0,0,0,0.2);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .success {
            background: rgba(0,255,0,0.2);
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>� Laravel is Working!</h1>
        
        <div class="success">
            <h2>✅ SUCCESS!</h2>
            <p><strong>Your Laravel backend is running on Railway!</strong></p>
        </div>
        
        <p><strong>Environment:</strong> {{ app()->environment() }}</p>
        <p><strong>Laravel Version:</strong> {{ app()->version() }}</p>
        <p><strong>PHP Version:</strong> {{ phpversion() }}</p>
        <p><strong>Server Time:</strong> {{ date('Y-m-d H:i:s') }}</p>
        
        <div style="margin-top: 2rem;">
            <p>� <strong>Next Steps:</strong></p>
            <p>Configure your database and run migrations</p>
        </div>
    </div>
</body>
</html>
