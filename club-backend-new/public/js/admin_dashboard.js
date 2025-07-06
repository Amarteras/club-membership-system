// Smart API URL detection (works for both local and production)
const API_BASE_URL = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1' 
    ? 'http://localhost:8000/api' 
    : 'https://leisuresportclub.onrender.com/api';

let membershipChart = null;

document.addEventListener('DOMContentLoaded', async function () {
    console.log('Admin dashboard loading...');
    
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
        await loadDashboardData(token);
    } catch (error) {
        console.error('Error loading dashboard:', error);
        showError('Failed to load dashboard data: ' + error.message);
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

async function loadDashboardData(token) {
    const response = await fetch(`${API_BASE_URL}/admin/dashboard`, {
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    });

    if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
    }

    const data = await response.json();
    console.log('Dashboard data received:', data);

    if (!data.success) {
        throw new Error(data.message || 'Unknown error');
    }

    if (!data.user || !data.user.is_admin) {
        alert('Admin access required');
        window.location.href = 'login.html';
        return;
    }

    // Update admin info
    document.getElementById('adminName').textContent = data.user.name;

    // Process membership data (only assigned users)
    const membershipStats = {
        total: data.statistics.total_assigned_users,
        silver: data.statistics.silver_count,
        gold: data.statistics.gold_count,
        platinum: data.statistics.platinum_count
    };
    
    // Update statistics (excluding unassigned users)
    updateStatistics(membershipStats, data.assigned_users);
    
    // Create pie chart (only with assigned users)
    createMembershipChart(membershipStats);
    
    // Update user lists
    updateUserLists(data);
}

function updateStatistics(stats, assignedUsers) {
    document.getElementById('totalMembers').textContent = stats.total;
    document.getElementById('goldMembers').textContent = stats.gold;
    document.getElementById('silverMembers').textContent = stats.silver;
    document.getElementById('platinumMembers').textContent = stats.platinum;
}

function createMembershipChart(stats) {
    const ctx = document.getElementById('membershipChart').getContext('2d');
    
    // Destroy existing chart if it exists
    if (membershipChart) {
        membershipChart.destroy();
    }

    const chartData = [];
    const labels = [];
    const colors = [];
    
    // Only include assigned users in the chart
    if (stats.silver > 0) {
        labels.push('Silver');
        chartData.push(stats.silver);
        colors.push('#C0C0C0');
    }
    
    if (stats.gold > 0) {
        labels.push('Gold');
        chartData.push(stats.gold);
        colors.push('#FFD700');
    }
    
    if (stats.platinum > 0) {
        labels.push('Platinum');
        chartData.push(stats.platinum);
        colors.push('#E5E4E2');
    }

    // Show message if no assigned users
    if (chartData.length === 0) {
        const chartContainer = document.getElementById('membershipChart').parentElement;
        chartContainer.innerHTML = '<div style="text-align: center; padding: 40px; color: #666;">No assigned members yet</div>';
        return;
    }

    membershipChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: chartData,
                backgroundColor: colors,
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const percentage = ((value / stats.total) * 100).toFixed(1);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

function updateUserLists(data) {
    // Update recent members (show latest 5 assigned users only)
    const recentMembers = data.assigned_users.slice(-5).reverse();
    const recentMembersContainer = document.getElementById('recentMembers');
    
    if (recentMembers.length === 0) {
        recentMembersContainer.innerHTML = '<div class="loading">No assigned members found</div>';
    } else {
        recentMembersContainer.innerHTML = recentMembers.map(user => {
            const tier = user.membership_tier || 'Unassigned';
            return createUserListItem(user, tier);
        }).join('');
    }

    // Update members by tier (only assigned users)
    const membersByTierContainer = document.getElementById('membersByTier');
    let tierHTML = '';
    
    for (const [tierName, users] of Object.entries(data.users_by_tier)) {
        if (users.length > 0) {
            tierHTML += `<div style="margin-bottom: 1rem;">
                <h4 style="color: #671A1A; margin-bottom: 0.5rem; padding: 0.5rem; background: #f8f9fa; border-radius: 4px;">
                    ${tierName} Tier (${users.length})
                </h4>
                ${users.map(user => createUserListItem(user, tierName)).join('')}
            </div>`;
        }
    }
    
    if (!tierHTML) {
        tierHTML = '<div class="loading">No tier data available</div>';
    }
    
    membersByTierContainer.innerHTML = tierHTML;
}

function createUserListItem(user, tier) {
    const initials = user.name.split(' ').map(n => n[0]).join('').toUpperCase();
    const tierClass = `tier-${tier.toLowerCase()}`;
    
    return `
        <div class="user-item">
            <div class="user-avatar">${initials}</div>
            <div class="user-info">
                <h4>${user.name}</h4>
                <p>${user.email}</p>
            </div>
            <span class="tier-badge ${tierClass}">${tier}</span>
        </div>
    `;
}

function showError(message) {
    const mainContent = document.querySelector('.main-content');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error';
    errorDiv.textContent = message;
    mainContent.insertBefore(errorDiv, mainContent.firstChild);
}
