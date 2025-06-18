<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Register - Club Membership</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet"/>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <style>
            .membership-card {
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 15px;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .membership-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            .membership-card.selected {
                border-color: #711c1c;
                background-color: #f8f9fa;
            }
            .profile-picture-preview {
                width: 100px;
                height: 100px;
                border-radius: 50%;
                object-fit: cover;
                margin: 10px auto;
                display: none;
            }
            .membership-section {
                margin-top: 20px;
            }
            .membership-options {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 15px;
                margin-top: 10px;
            }
            .price {
                font-weight: bold;
                color: #711c1c;
                margin-top: 10px;
            }
        </style>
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
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

                    <!-- Profile Picture -->
                    <div class="text-center">
                        <img id="profile-preview" class="profile-picture-preview" src="#" alt="Profile Preview">
        <div>
                            <label for="profile_picture">Profile Picture</label>
                            <input type="file" id="profile_picture" name="profile_picture" accept="image/*" onchange="previewImage(this)" />
                        </div>
        </div>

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

                    <button type="submit" class="login-btn">Register & Continue to Payment</button>
                </form>

                <p class="signup">Already have an account? <a href="{{ route('login') }}">Log In</a></p>
            </div>
        </div>

        <script>
            function selectMembership(type) {
                // Remove selected class from all cards
                document.querySelectorAll('.membership-card').forEach(card => {
                    card.classList.remove('selected');
                });
                
                // Add selected class to clicked card
                event.currentTarget.classList.add('selected');
                
                // Set the radio button value
                document.querySelector(`input[value="${type}"]`).checked = true;
            }

            function previewImage(input) {
                const preview = document.getElementById('profile-preview');
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
    </body>
</html>
