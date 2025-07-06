<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Register - Club Membership</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
    </head>
    <body>
        <div class="container">
            <div class="left-panel">
                <div class="image-container">
                    <img src="{{ asset('img/leisure.jpg') }}" alt="Leisure Image"/>
                </div>
            </div>
            <div class="right-panel">
                <h1>Register</h1>
                <form method="POST" id="registerForm">
                    @csrf
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required />

                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required />

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required />
                    <p class="note">It must be a combination of minimum 8 letters, numbers and symbols.</p>

                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" required />

                    <!-- Membership Selection -->
                    <div class="membership-section">
                        <label>Select Membership Type</label>
                        <div class="membership-options">
                            <!-- Silver Membership -->
                            <div class="membership-card" onclick="selectMembership('silver')">
                                <h4>Silver</h4>
                                <p>Basic Access</p>
                                <ul>
                                    <li>✓ Basic Facilities</li>
                                    <li>✓ Standard Support</li>
                                    <li>✓ Monthly Newsletter</li>
                                </ul>
                                <p class="price">$50/month</p>
                                <input type="radio" name="membership_type" value="silver" class="d-none" required>
                            </div>

                            <!-- Gold Membership -->
                            <div class="membership-card" onclick="selectMembership('gold')">
                                <h4>Gold</h4>
                                <p>Premium Access</p>
                                <ul>
                                    <li>✓ All Silver Benefits</li>
                                    <li>✓ Priority Support</li>
                                    <li>✓ Exclusive Events</li>
                                    <li>✓ Discount on Products</li>
                                </ul>
                                <p class="price">$100/month</p>
                                <input type="radio" name="membership_type" value="gold" class="d-none">
                            </div>

                            <!-- Platinum Membership -->
                            <div class="membership-card" onclick="selectMembership('platinum')">
                                <h4>Platinum</h4>
                                <p>VIP Access</p>
                                <ul>
                                    <li>✓ All Gold Benefits</li>
                                    <li>✓ 24/7 Support</li>
                                    <li>✓ VIP Events</li>
                                    <li>✓ Free Products</li>
                                    <li>✓ Personal Assistant</li>
                                </ul>
                                <p class="price">$200/month</p>
                                <input type="radio" name="membership_type" value="platinum" class="d-none">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="register-btn">Register & Continue to Payment</button>
                </form>

                <p class="login-link">Already have an account? <a href="{{ route('login') }}">Log In</a></p>
            </div>
        </div>

        <script src="{{ asset('js/register.js') }}"></script>
    </body>
</html>
