// Smart API URL detection (works for both local and production)
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? 'http://localhost:8000/api' 
    : 'https://leisuresportclub.onrender.com/api';

let allUsers = [];
let filteredUsers = [];

document.addEventListener('DOMContentLoaded', async function () {
    console.log('Manage Users page loading...');
    
    const token = localStorage.getItem('auth_token');
    console.log('Token exists:', !!token);
    
    if (!token) {
        console.log('No token found, redirecting to login');
        alert('Please log in to access admin dashboard');
        window.location.href = 'login.html';
        return;
    }

    // Setup logout functionality
    setupLogout(token);
    
    try {
        await loadUsersData(token);
    } catch (error) {
        console.error('Error loading users:', error);
        showError('Failed to load users data: ' + error.message);
    }
});

function setupLogout(token) {
    const logoutLink = document.getElementById('logoutLink');
    if (logoutLink) {
        logoutLink.addEventListener('click', async function (e) {
            e.preventDefault();

            try {
                await fetch(`${API_BASE_URL}/logout`, {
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
}

async function loadUsersData(token) {
    const response = await fetch(`${API_BASE_URL}/admin/manage-users`, {
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    });

    if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
    }

    const data = await response.json();
    console.log('Users data received:', data);

    if (!data.success) {
        throw new Error(data.message || 'Unknown error');
    }

    // Store data globally
    allUsers = data.data.users;
    filteredUsers = [...allUsers];

    // Update admin info (assuming first admin user in list)
    const adminUser = allUsers.find(user => user.is_admin);
    if (adminUser) {
        document.getElementById('adminName').textContent = adminUser.name;
    }

    // Update statistics
    updateStatistics(data.data.statistics);
    
    // Display users table
    displayUsersTable(filteredUsers);
}

function updateStatistics(stats) {
    document.getElementById('totalUsers').textContent = stats.total_users;
    document.getElementById('assignedUsers').textContent = stats.assigned_users;
    document.getElementById('unassignedUsers').textContent = stats.unassigned_users;
    document.getElementById('adminUsers').textContent = stats.admin_users;
}

function displayUsersTable(users) {
    const tbody = document.getElementById('usersTableBody');
    
    if (users.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" style="text-align: center; padding: 40px; color: #666;">
                    No users found matching the current filters.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = users.map(user => {
        const tier = user.membership_tier || (user.is_admin ? 'Admin' : 'Unassigned');
        const tierClass = getTierClass(tier);
        const createdDate = new Date(user.created_at).toLocaleDateString();
        const lastActivity = new Date(user.last_login).toLocaleDateString();
        
        return `
            <tr>
                <td>${user.id}</td>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td><span class="tier-badge ${tierClass}">${tier}</span></td>
                <td>${user.points}</td>
                <td>${user.monthly_bookings}</td>
                <td>${createdDate}</td>
                <td>${lastActivity}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-sm btn-primary" onclick="viewUser(${user.id})" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-sm btn-warning" onclick="editUser(${user.id})" title="Edit User">
                            <i class="fas fa-edit"></i>
                        </button>
                        ${!user.is_admin ? `
                            <button class="btn-sm btn-danger" onclick="deleteUser(${user.id})" title="Delete User">
                                <i class="fas fa-trash"></i>
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function getTierClass(tier) {
    switch(tier?.toLowerCase()) {
        case 'silver': return 'tier-silver';
        case 'gold': return 'tier-gold';
        case 'platinum': return 'tier-platinum';
        case 'admin': return 'tier-admin';
        default: return 'tier-unassigned';
    }
}

function applyFilters() {
    const tierFilter = document.getElementById('tierFilter').value;
    const searchInput = document.getElementById('searchInput').value.toLowerCase();

    filteredUsers = allUsers.filter(user => {
        // Tier filter
        const userTier = user.membership_tier || (user.is_admin ? 'Admin' : 'Unassigned');
        const tierMatch = !tierFilter || userTier === tierFilter;

        // Search filter
        const searchMatch = !searchInput || 
            user.name.toLowerCase().includes(searchInput) ||
            user.email.toLowerCase().includes(searchInput);

        return tierMatch && searchMatch;
    });

    displayUsersTable(filteredUsers);
}

function clearFilters() {
    document.getElementById('tierFilter').value = '';
    document.getElementById('searchInput').value = '';
    filteredUsers = [...allUsers];
    displayUsersTable(filteredUsers);
}

function viewUser(userId) {
    const user = allUsers.find(u => u.id === userId);
    if (user) {
        alert(`User Details:\n\nName: ${user.name}\nEmail: ${user.email}\nTier: ${user.membership_tier || 'Unassigned'}\nPoints: ${user.points}\nMonthly Bookings: ${user.monthly_bookings}\nAdmin: ${user.is_admin ? 'Yes' : 'No'}`);
    }
}

function editUser(userId) {
    const user = allUsers.find(u => u.id === userId);
    if (user) {
        // For now, just show an alert. In a real app, this would open an edit modal/form
        alert(`Edit functionality for ${user.name} would be implemented here.\n\nThis could include:\n- Updating membership tier\n- Adjusting points\n- Changing user details\n- Resetting monthly bookings`);
    }
}

function deleteUser(userId) {
    const user = allUsers.find(u => u.id === userId);
    if (user && !user.is_admin) {
        if (confirm(`Are you sure you want to delete user "${user.name}"?\n\nThis action cannot be undone.`)) {
            // For now, just show an alert. In a real app, this would make an API call
            alert(`Delete functionality for ${user.name} would be implemented here.\n\nThis would:\n- Remove the user from the database\n- Cancel any active bookings\n- Log the deletion for audit purposes`);
        }
    }
}

function showError(message) {
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="9" style="text-align: center; padding: 40px; color: #dc3545;">
                <i class="fas fa-exclamation-triangle"></i><br>
                ${message}
            </td>
        </tr>
    `;
}

// Setup search input to filter on Enter key
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                applyFilters();
            }
        });
    }
});
