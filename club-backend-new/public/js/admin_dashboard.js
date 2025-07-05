document.addEventListener('DOMContentLoaded', async function() {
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
                await fetch(window.buildApiUrl('/logout'), {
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
        const response = await fetch(window.buildApiUrl('/admin/dashboard'), {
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

    // User Management Modal Logic (moved inside DOMContentLoaded)
    const manageUsersBtn = document.getElementById('manageUsers');
    const userModal = document.getElementById('userManagementModal');
    const closeUserModal = document.getElementById('closeUserModal');
    const userListContainer = document.getElementById('userListContainer');
    const userFormContainer = document.getElementById('userFormContainer');
    const addUserBtn = document.getElementById('addUserBtn');
    
    // Use the global API configuration
    // Make sure config.js is loaded before this file

    function openUserModal() {
        userModal.style.display = 'block';
        userFormContainer.style.display = 'none';
        fetchUsers();
    }
    function closeUserModalFn() {
        userModal.style.display = 'none';
    }
    manageUsersBtn.onclick = openUserModal;
    closeUserModal.onclick = closeUserModalFn;
    window.onclick = function(event) {
        if (event.target === userModal) userModal.style.display = 'none';
    };

    function fetchUsers() {
        userListContainer.innerHTML = '<p>Loading users...</p>';
        fetch(window.buildApiUrl('/admin/users'), {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                renderUserList(data.data);
            } else {
                userListContainer.innerHTML = '<p>Failed to load users.</p>';
            }
        });
    }

    function renderUserList(users) {
        let html = '<table><tr><th>Name</th><th>Email</th><th>Admin</th><th>Actions</th></tr>';
        users.forEach(user => {
            html += `<tr>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${user.is_admin ? 'Yes' : 'No'}</td>
                <td>
                    <button onclick="editUser(${user.id})">Edit</button>
                    <button onclick="deleteUser(${user.id})">Delete</button>
                </td>
            </tr>`;
        });
        html += '</table>';
        userListContainer.innerHTML = html;
    }

    addUserBtn.onclick = function() {
        showUserForm();
    };

    function showUserForm(user = null) {
        userFormContainer.style.display = 'block';
        userFormContainer.innerHTML = `
            <form id="userForm">
                <input type="hidden" name="id" value="${user ? user.id : ''}">
                <label>Name: <input type="text" name="name" value="${user ? user.name : ''}" required></label><br>
                <label>Email: <input type="email" name="email" value="${user ? user.email : ''}" required></label><br>
                <label>Password: <input type="password" name="password" ${user ? '' : 'required'}></label><br>
                <label>Admin: <input type="checkbox" name="is_admin" ${user && user.is_admin ? 'checked' : ''}></label><br>
                <button type="submit">${user ? 'Update' : 'Create'}</button>
                <button type="button" id="cancelUserForm">Cancel</button>
            </form>
        `;
        document.getElementById('cancelUserForm').onclick = function() {
            userFormContainer.style.display = 'none';
        };
        document.getElementById('userForm').onsubmit = function(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = {
                name: formData.get('name'),
                email: formData.get('email'),
                is_admin: formData.get('is_admin') ? true : false
            };
            if (formData.get('password')) data.password = formData.get('password');
            if (user) {
                // Update
                fetch(window.buildApiUrl(`/admin/users/${user.id}`), {
                    method: 'PUT',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(() => {
                    userFormContainer.style.display = 'none';
                    fetchUsers();
                });
            } else {
                // Create
                fetch(window.buildApiUrl('/admin/users'), {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(() => {
                    userFormContainer.style.display = 'none';
                    fetchUsers();
                });
            }
        };
    }

    window.editUser = function(id) {
        fetch(window.buildApiUrl(`/admin/users/${id}`), {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showUserForm(data.data);
            }
        });
    };

    window.deleteUser = function(id) {
        if (!confirm('Are you sure you want to delete this user?')) return;
        fetch(window.buildApiUrl(`/admin/users/${id}`), {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('auth_token')}`,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(() => {
            fetchUsers();
        });
    };

}); 