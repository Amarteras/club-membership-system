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

// Form validation and submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerForm');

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
        // Prepare data for localStorage
        const plainData = {};
        formData.forEach((value, key) => {
            if (key !== 'profile_picture') {
                plainData[key] = value;
            }
        });
        localStorage.setItem('pending_registration', JSON.stringify(plainData));
        window.location.href = 'payment.html';
    });
});