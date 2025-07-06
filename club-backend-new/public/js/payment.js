// Simulated payment JS
// Smart API URL detection (works for both local and production)
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? 'http://127.0.0.1:8000/api' 
    : 'https://leisuresportclub.onrender.com/api';
document.addEventListener('DOMContentLoaded', function() {
    // Check for registration data
    const regData = JSON.parse(localStorage.getItem('registration_data'));
    if (!regData) {
        alert('Registration data missing. Please register again.');
        window.location.href = 'register.html';
        return;
    }
    // Show registration summary
    const summaryDiv = document.getElementById('registrationSummary');
    summaryDiv.innerHTML = `<h3>Confirm Your Details</h3>
        <ul>
            <li><strong>Name:</strong> ${regData.name || ''}</li>
            <li><strong>Email:</strong> ${regData.email || ''}</li>
            <li><strong>Membership Type:</strong> ${regData.membership_type || ''}</li>
        </ul>
        <p>If any information is incorrect, <a href='register.html'>go back and edit your registration</a>.</p>`;

    const form = document.getElementById('paymentForm');
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        // Simulate payment validation
        const cardNumber = form.card_number.value.replace(/\s+/g, '');
        const expiry = form.expiry.value;
        const cvc = form.cvc.value;
        if (cardNumber.length !== 16 || isNaN(cardNumber)) {
            alert('Invalid card number');
            return;
        }
        if (!/^\d{2}\/\d{2}$/.test(expiry)) {
            alert('Invalid expiry date');
            return;
        }
        if (cvc.length !== 3 || isNaN(cvc)) {
            alert('Invalid CVC');
            return;
        }
        // Prepare FormData for registration (no profile picture)
        const formData = new FormData();
        for (const key in regData) {
            formData.append(key, regData[key]);
        }
        try {
            const response = await fetch(`${API_BASE_URL}/register`, {
                method: 'POST',
                body: formData
            });
            const data = await response.json();
            if (data.success) {
                localStorage.removeItem('registration_data');
                localStorage.setItem('auth_token', data.data.token);
                localStorage.setItem('user_name', data.data.user.name);
                localStorage.setItem('membership_type', data.data.user.membership_type);
                if (typeof data.data.user.is_admin !== 'undefined') {
                    localStorage.setItem('is_admin', data.data.user.is_admin);
                }
                if (data.data.user.is_admin) {
                    alert('Registration and payment successful!');
                    window.location.href = 'admin_dashboard.html';
                } else {
                    alert('Registration and payment successful!');
                    window.location.href = 'dashboard.html';
                }
            } else {
                // Show backend error details for easier debugging
                let errorMsg = 'Registration failed.';
                if (data.errors) {
                    const errorMessages = Object.values(data.errors).flat().join('\n');
                    errorMsg += '\n' + errorMessages;
                } else if (data.error) {
                    errorMsg += '\n' + data.error;
                } else if (data.message) {
                    errorMsg += '\n' + data.message;
                }
                alert(errorMsg);
            }
        } catch (error) {
            console.error('Registration error:', error);
            alert('Registration failed. Please try again.');
        }
    });
});
