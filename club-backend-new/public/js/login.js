// Login page JavaScript functionality

// Use the global API configuration
// Make sure config.js is loaded before this file

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('loginForm');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(form);
        const email = formData.get('email');
        const password = formData.get('password');
        
        // Basic validation
        if (!email || !password) {
            alert('Please fill in all fields');
            return;
        }
        
        // Show loading state
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.textContent;
        submitButton.textContent = 'Logging in...';
        submitButton.disabled = true;
        
        try {
            // Send login request using the global API helper
            const data = await window.apiRequest('/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });
            
            if (data.success) {
                // Store token and user data
                localStorage.setItem('auth_token', data.data.token);
                localStorage.setItem('user_name', data.data.user.name);
                localStorage.setItem('membership_type', data.data.user.membership_type);
                if (typeof data.data.user.is_admin !== 'undefined') {
                    localStorage.setItem('is_admin', data.data.user.is_admin);
                }
                // Redirect based on admin status
                if (data.data.user.is_admin) {
                    alert('Login successful!');
                    window.location.href = 'admin_dashboard.html';
                } else {
                    alert('Login successful!');
                    window.location.href = 'dashboard.html';
                }
            } else {
                alert('Login failed: ' + data.message);
            }
        } catch (error) {
            console.error('Login error:', error);
            alert('Login failed. Please try again.');
        } finally {
            // Reset button state
            submitButton.textContent = originalText;
            submitButton.disabled = false;
        }
    });
}); 