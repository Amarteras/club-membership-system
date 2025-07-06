document.addEventListener('DOMContentLoaded', async function() {
    const token = localStorage.getItem('auth_token');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    try {
        // Fetch admin data
        const response = await fetch('https://club-membership-system.onrender.com/api/admin/dashboard', {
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

        // Populate form fields
        document.getElementById('name').value = data.user.name;
        document.getElementById('email').value = data.user.email;
        
        // Populate account details
        document.getElementById('joinDate').textContent = data.user.join_date ? new Date(data.user.join_date).toLocaleDateString() : 'N/A';
        document.getElementById('lastLogin').textContent = data.user.last_login ? new Date(data.user.last_login).toLocaleString() : 'N/A';
        document.getElementById('accountStatus').textContent = data.user.status || 'Active';

        // If profile picture URL is provided by API, update the image
        if (data.user.profile_picture) {
            document.getElementById('profileImage').src = data.user.profile_picture;
        }
    } catch (e) {
        console.error('Error fetching admin data:', e);
        window.location.href = 'login.html';
    }

    // Profile picture preview
    document.getElementById('profilePicture').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImage').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submission
    document.getElementById('profileForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData();
        formData.append('name', document.getElementById('name').value);
        formData.append('email', document.getElementById('email').value);
        const profilePicture = document.getElementById('profilePicture').files[0];
        if (profilePicture) {
            formData.append('profile_picture', profilePicture);
        }

        try {
            const response = await fetch('https://club-membership-system.onrender.com/api/admin/profile', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                body: formData
            });
            if (!response.ok) throw new Error('Failed to update profile');
            const data = await response.json();
            alert('Profile updated successfully!');
            // Update account details if needed
            document.getElementById('joinDate').textContent = data.user.join_date ? new Date(data.user.join_date).toLocaleDateString() : 'N/A';
            document.getElementById('lastLogin').textContent = data.user.last_login ? new Date(data.user.last_login).toLocaleString() : 'N/A';
            document.getElementById('accountStatus').textContent = data.user.status || 'Active';
        } catch (e) {
            console.error('Error updating profile:', e);
            alert('Failed to update profile. Please try again.');
        }
    });

    // Logout functionality
    document.getElementById('logoutLink').addEventListener('click', function(e) {
        e.preventDefault();
        localStorage.removeItem('auth_token');
        window.location.href = 'login.html';
    });
});