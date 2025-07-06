// Smart API URL detection (works for both local and production)
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? 'http://127.0.0.1:8000/api' 
    : 'https://leisuresportclub.onrender.com/api';
const token = localStorage.getItem('auth_token');

document.addEventListener('DOMContentLoaded', () => {
    if (!token) {
        window.location.href = 'login.html';
        return;
    }

    const activitiesContainer = document.getElementById('activitiesContainer');
    const activityModal = document.getElementById('activityModal');
    const closeModal = document.getElementById('closeModal');
    const addActivityBtn = document.getElementById('addActivityBtn');
    const activityForm = document.getElementById('activityForm');

    const modalTitle = document.getElementById('modalTitle');
    const activityId = document.getElementById('activityId');
    const activityTitle = document.getElementById('activityTitle');
    const activityDesc = document.getElementById('activityDesc');
    const activityDate = document.getElementById('activityDate');

    // Open modal to add
    addActivityBtn.onclick = () => {
        modalTitle.textContent = 'Add Activity';
        activityForm.reset();
        activityId.value = '';
        activityModal.style.display = 'block';
    };

    // Close modal
    closeModal.onclick = () => {
        activityModal.style.display = 'none';
    };

    window.onclick = (e) => {
        if (e.target === activityModal) {
            activityModal.style.display = 'none';
        }
    };

    // Handle form submit
    activityForm.onsubmit = async function (e) {
        e.preventDefault();
        const id = activityId.value;
        const method = id ? 'PUT' : 'POST';
        const url = id ? `${API_BASE_URL}/admin/activities/${id}` : `${API_BASE_URL}/admin/activities`;

        const payload = {
            title: activityTitle.value,
            description: activityDesc.value,
            date: activityDate.value,
        };

        try {
            const res = await fetch(url, {
                method: method,
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (data.success) {
                activityModal.style.display = 'none';
                fetchActivities();
            } else {
                alert(data.message || 'Failed to save activity.');
            }
        } catch (err) {
            console.error(err);
            alert('Error saving activity.');
        }
    };

    // Fetch and render activities
    async function fetchActivities() {
        try {
            const res = await fetch(`${API_BASE_URL}/admin/activities`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) {
                renderActivities(data.data);
            } else {
                activitiesContainer.innerHTML = '<p>Failed to load activities.</p>';
            }
        } catch (err) {
            console.error(err);
            activitiesContainer.innerHTML = '<p>Error loading activities.</p>';
        }
    }

    function renderActivities(activities) {
        if (!activities.length) {
            activitiesContainer.innerHTML = '<p>No activities found.</p>';
            return;
        }

        let html = `
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
        `;

        activities.forEach(activity => {
            html += `
                <tr>
                    <td>${activity.title}</td>
                    <td>${activity.description}</td>
                    <td>${activity.date}</td>
                    <td>
                        <button onclick="editActivity(${activity.id})">Edit</button>
                        <button onclick="deleteActivity(${activity.id})">Delete</button>
                    </td>
                </tr>
            `;
        });

        html += '</tbody></table>';
        activitiesContainer.innerHTML = html;
    }

    // Expose these globally for onclick handlers
    window.editActivity = async function (id) {
        try {
            const res = await fetch(`${API_BASE_URL}/admin/activities/${id}`, {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (data.success) {
                const activity = data.data;
                modalTitle.textContent = 'Edit Activity';
                activityId.value = activity.id;
                activityTitle.value = activity.title;
                activityDesc.value = activity.description;
                activityDate.value = activity.date;
                activityModal.style.display = 'block';
            } else {
                alert('Failed to load activity.');
            }
        } catch (err) {
            console.error(err);
            alert('Error loading activity.');
        }
    };

    window.deleteActivity = async function (id) {
        if (!confirm('Are you sure you want to delete this activity?')) return;
        try {
            await fetch(`${API_BASE_URL}/admin/activities/${id}`, {
                method: 'DELETE',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            });
            fetchActivities();
        } catch (err) {
            console.error(err);
            alert('Failed to delete activity.');
        }
    };

    // Initial load
    fetchActivities();
});
