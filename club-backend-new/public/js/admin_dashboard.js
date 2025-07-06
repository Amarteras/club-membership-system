document.addEventListener('DOMContentLoaded', async function () {
    const token = localStorage.getItem('auth_token');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    const logoutLink = document.getElementById('logoutLink');
    if (logoutLink) {
        logoutLink.addEventListener('click', async function (e) {
            e.preventDefault();

            try {
                await fetch('https://club-membership-system.onrender.com/api/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    }
                });
            } catch (err) {
                console.warn('Logout request failed, maybe already logged out');
            }

            localStorage.removeItem('auth_token');
            window.location.href = 'login.html';
        });
    }

    try {
        const response = await fetch('https://club-membership-system.onrender.com/api/admin/dashboard', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (!data.success || !data.user || !data.user.is_admin) {
            window.location.href = 'login.html';
            return;
        }

        document.getElementById('adminName').textContent = data.user.name;
        document.getElementById('adminEmail').textContent = data.user.email;

        // Populate All Registered Users
        const allUsersList = document.getElementById('allUsersList');
        allUsersList.innerHTML = data.all_users.map(user =>
            `<div class="user-list-item">
                <span>${user.name}</span>
                <span>${user.email}</span>
            </div>`
        ).join('');

        // Populate Users by Membership Tier
        const usersByTier = document.getElementById('usersByTier');
        usersByTier.innerHTML = '';
        for (const tier in data.users_by_tier) {
            const users = data.users_by_tier[tier];
            if (users.length > 0) {
                const tierSection = document.createElement('div');
                tierSection.classList.add('user-tier-section');
                tierSection.innerHTML = `<h4>${tier} Tier</h4>` +
                    users.map(user =>
                        `<div class="user-list-item">
                            <span>${user.name}</span>
                            <span>${user.email}</span>
                        </div>`
                    ).join('');
                usersByTier.appendChild(tierSection);
            }
        }
    } catch (error) {
        console.error('Error loading dashboard:', error);
        window.location.href = 'login.html';
    }
});
