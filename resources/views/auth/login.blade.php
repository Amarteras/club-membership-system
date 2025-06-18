<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Login Page</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    </head>
    <body>
        <div class="container">
            <div class="left-panel">
                <div class="image-container">
                    <img src="{{ asset('img/leisure.jpg') }}" alt="Leisure Image"/>
                </div>
            </div>
            <div class="right-panel">
                <h1>Log In</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Email" required />

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password" required />
                    <p class="note">It must be a combination of minimum 8 letters, numbers and symbols.</p>

                    <div class="options">
                        <label><input type="checkbox" name="remember" id="remember_me" />Remember me</label>
                        <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>

                    <button type="submit" class="login-btn">Log In</button>
                </form>

                <div class="social-login">
                    <button class="google-btn"><span>G</span>Log in with Google</button>
                    <button class="apple-btn"><span>A</span>Log in with Apple</button>
        </div>

                <p class="signup">No account yet? <a href="{{ route('register') }}">Sign Up</a></p>
        </div>
        </div>
    </body>
</html>
