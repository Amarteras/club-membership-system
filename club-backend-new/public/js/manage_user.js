// Smart API URL detection (works for both local and production)
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? 'http://127.0.0.1:8000/api' 
    : 'https://leisuresportclub.onrender.com/api';

document.addEventListener('DOMContentLoaded', () => {
    const token = localStorage.getItem('auth_token');
    if (!token) {
        window.location.href = 'login.html';
        return;
    }
    const userTableBody = document.getElementById('userTableBody');

    // Fetch users from backend
    fetch(`${API_BASE_URL}/admin/users`, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        userTableBody.innerHTML = '';
        if (data.success && Array.isArray(data.data)) {
            data.data.forEach(user => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${user.id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>
                        <select data-id="${user.id}" class="membership-select">
                            <option value="Bronze" ${user.membership === 'Bronze' ? 'selected' : ''}>Bronze</option>
                            <option value="Silver" ${user.membership === 'Silver' ? 'selected' : ''}>Silver</option>
                            <option value="Gold" ${user.membership === 'Gold' ? 'selected' : ''}>Gold</option>
                            <option value="Platinum" ${user.membership === 'Platinum' ? 'selected' : ''}>Platinum</option>
                        </select>
                    </td>
                    <td class="status-cell">${user.status || 'Active'}</td>
                    <td>
                        <button class="deactivate-btn" data-id="${user.id}" ${user.status === 'Inactive' ? 'disabled' : ''}>Deactivate</button>
                    </td>
                `;
                userTableBody.appendChild(row);
            });
        } else {
            userTableBody.innerHTML = '<tr><td colspan="6">No users found.</td></tr>';
        }
    })
    .catch(err => {
        userTableBody.innerHTML = '<tr><td colspan="6">Failed to load users.</td></tr>';
    });

    // Handle membership change
    userTableBody.addEventListener('change', function (e) {
        if (e.target.classList.contains('membership-select')) {
            const userId = e.target.dataset.id;
            const newMembership = e.target.value;
            fetch(`${API_BASE_URL}/admin/users/${userId}`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ membership: newMembership })
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    alert('Failed to update membership: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(() => {
                alert('Failed to update membership.');
            });
        }
    });

    // Handle deactivate button
    userTableBody.addEventListener('click', function (e) {
        if (e.target.classList.contains('deactivate-btn')) {
            const userId = e.target.dataset.id;
            fetch(`${API_BASE_URL}/admin/users/${userId}`, {
                method: 'PUT',
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify({ status: 'Inactive' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const row = e.target.closest('tr');
                    row.querySelector('.status-cell').textContent = 'Inactive';
                    e.target.disabled = true;
                } else {
                    alert('Failed to deactivate user: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(() => {
                alert('Failed to deactivate user.');
            });
        }
    });
});
