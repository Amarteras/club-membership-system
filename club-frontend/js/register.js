// Register page JavaScript functionality

// API base URL - update this to match your Laravel backend URL
const API_BASE_URL = 'http://localhost:8000/api';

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

// Form validation and submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(form);
        const password = formData.get('password');
        const passwordConfirmation = formData.get('password_confirmation');
        const membershipType = formData.get('membership_type');
        
        // Validate password
        if (password.length < 8) {
            alert('Password must be at least 8 characters long');
            return;
        }
        
        // Validate password confirmation
        if (password !== passwordConfirmation) {
            alert('Passwords do not match');
            return;
        }
        
        // Validate membership selection
        if (!membershipType) {
            alert('Please select a membership type');
            return;
        }
        
        // Show loading state
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.textContent = 'Registering...';
        submitButton.disabled = true;
        
        try {
            // Send registration request to Laravel API
            const response = await fetch(`${API_BASE_URL}/register`, {
                method: 'POST',
                body: formData // FormData automatically sets the correct Content-Type for file uploads
            });
            
            const data = await response.json();
            
            if (data.success) {
                // Store token and user data
                localStorage.setItem('auth_token', data.data.token);
                localStorage.setItem('user_name', data.data.user.name);
                localStorage.setItem('membership_type', data.data.user.membership_type);
                
                // Redirect to dashboard
                alert('Registration successful!');
                window.location.href = 'dashboard.html';
            } else {
                // Show validation errors
                if (data.errors) {
                    const errorMessages = Object.values(data.errors).flat().join('\n');
                    alert('Registration failed:\n' + errorMessages);
                } else {
                    alert('Registration failed: ' + data.message);
                }
            }
        } catch (error) {
            console.error('Registration error:', error);
            alert('Registration failed. Please try again.');
        } finally {
            // Reset button state
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        }
    });
    
    // Real-time password validation
    const passwordInput = document.getElementById('password');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    
    function validatePassword() {
        const password = passwordInput.value;
        const confirmPassword = passwordConfirmInput.value;
        
        if (confirmPassword && password !== confirmPassword) {
            passwordConfirmInput.setCustomValidity('Passwords do not match');
        } else {
            passwordConfirmInput.setCustomValidity('');
        }
    }
    
    passwordInput.addEventListener('input', validatePassword);
    passwordConfirmInput.addEventListener('input', validatePassword);
}); 