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
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 2rem;
            background: rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .status {
            background: rgba(255,255,255,0.2);
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 5px;
            text-align: left;
        }
        .success { background: rgba(0,255,0,0.2); }
        .error { background: rgba(255,0,0,0.2); }
        .links a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 2px solid white;
            border-radius: 5px;
            margin: 0 0.5rem;
            display: inline-block;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏆 Club Membership System</h1>
        <p><strong>🎉 Laravel Backend is Running Successfully!</strong></p>
        
        <div class="status success">
            <h3>✅ System Status:</h3>
            <p><strong>Environment:</strong> {{ app()->environment() }}</p>
            <p><strong>Laravel Version:</strong> {{ app()->version() }}</p>
            <p><strong>PHP Version:</strong> {{ phpversion() }}</p>
            <p><strong>Current URL:</strong> {{ url('/') }}</p>
            <p><strong>Database:</strong> {{ config('database.default') }}</p>
        </div>

        @php
            try {
                $userCount = \App\Models\User::count();
                $membershipCount = \App\Models\Membership::count();
                $dbStatus = "Connected ✅";
            } catch(\Exception $e) {
                $userCount = "Error";
                $membershipCount = "Error";
                $dbStatus = "Connection Failed ❌: " . $e->getMessage();
            }
        @endphp

        <div class="status {{ strpos($dbStatus, 'Failed') ? 'error' : 'success' }}">
            <h3>🗄️ Database Status:</h3>
            <p><strong>Status:</strong> {!! $dbStatus !!}</p>
            @if($userCount !== "Error")
                <p><strong>Users:</strong> {{ $userCount }}</p>
                <p><strong>Memberships:</strong> {{ $membershipCount }}</p>
            @endif
        </div>
        
        <div class="links">
            <a href="/api/users" target="_blank">👥 View Users API</a>
            <a href="/api/memberships" target="_blank">💎 View Memberships API</a>
        </div>
        
        <p style="margin-top: 2rem;">
            <small>🚀 If you can see this page, your Laravel backend is deployed and running correctly!</small>
        </p>
    </div>
</body>
</html>
