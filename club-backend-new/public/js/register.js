// Register page JavaScript functionality

// API base URL - update this to match your Laravel backend URL
// Smart API URL detection (works for both local and production)
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? 'http://127.0.0.1:8000/api' 
    : 'https://leisuresportclub.onrender.com/api';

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
    
    form.addEventListener('submit', function(e) {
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

        // Save registration data to localStorage (including password confirmation)
        const registrationData = {};
        formData.forEach((value, key) => {
                registrationData[key] = value;
        });
        localStorage.setItem('registration_data', JSON.stringify(registrationData));

        // Redirect to payment page
        window.location.href = 'payment.html';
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
