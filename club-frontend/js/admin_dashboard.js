document.addEventListener('DOMContentLoaded', async function() {
    const token = localStorage.getItem('auth_token');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    try {
        const response = await fetch('http://localhost:8000/api/admin/dashboard', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        if (!response.ok) throw new Error('Not authorized');
        const data = await response.json();
        if (!data.user || !data.user.is_admin) {
            window.location.href = 'login.html';
            return;
        }
        // Set admin name/email
        document.getElementById('adminName').textContent = data.user.name;
        document.getElementById('adminEmail').textContent = data.user.email;
    } catch (e) {
        window.location.href = 'login.html';
    }

    // Optionally, add logout logic here if needed
}); 