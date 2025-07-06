<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Login - Club Membership</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
    </head>
    <body>
        <div class="container">
            <div class="left-panel">
                <div class="image-container">
                    <img src="{{ asset('img/leisure.jpg') }}" alt="Leisure Image"/>
                </div>
            </div>
            <div class="right-panel">
                <h2>Login</h2>
                <form method="POST" id="loginForm">
                    @csrf
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required />

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required />

                    <div class="options">
                        <label>
                            <input type="checkbox" name="remember" /> Remember me
                        </label>
                        <a href="forgot-password.html">Forgot Password?</a>
                    </div>

                    <button type="submit" class="login-btn">Login</button>
                </form>

                <p class="signup">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
            </div>
        </div>

        <script src="{{ asset('js/login.js') }}"></script>
    </body>
</html>
