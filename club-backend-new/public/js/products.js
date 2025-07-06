// Products page JavaScript functionality
const API_BASE_URL = 'http://localhost:8000/api';
let userPoints = 0; // Global variable to store user points

document.addEventListener('DOMContentLoaded', function() {
    console.log('Products page loaded, initializing...');
    
    // Check if products container exists
    const container = document.querySelector('.products') || document.getElementById('products-container');
    if (!container) {
        console.error('Products container not found!');
        return;
    }
    
    // Check if user is authenticated for redemption features
    const token = localStorage.getItem('auth_token');
    if (token) {
        // Load user points first, then load products
        loadUserPoints().then(() => {
            loadProducts();
        });
    } else {
        console.log('User not authenticated, showing guest view');
        loadProducts();
    }
});

function loadProducts() {
    fetch(`${API_BASE_URL}/products`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.length > 0) {
                displayProducts(data.data);
            } else {
                console.error('No products found, showing fallback products');
                displayFallbackProducts();
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            displayFallbackProducts();
        });
}

function displayFallbackProducts() {
    // Fallback products with the original design
    const fallbackProducts = [
        {
            id: 1,
            name: 'LEISURE SPORT CLUBHOUSE UNISEX JUMPER IN LIGHT PINK',
            image: 'img/pink.jpg',
            points_cost: 500
        },
        {
            id: 2,
            name: 'LEISURE SPORT CLUBHOUSE UNISEX JUMPER IN GREEN',
            image: 'img/green.jpg',
            points_cost: 500
        },
        {
            id: 3,
            name: 'LEISURE SPORT CLUBHOUSE UNISEX JUMPER IN BURNT ORANGE',
            image: 'img/orange.jpg',
            points_cost: 1600
        },
        {
            id: 4,
            name: 'LEISURE SPORT CLUBHOUSE UNISEX JUMPER IN WHITE',
            image: 'img/white.jpg',
            points_cost: 2000
        },
        {
            id: 5,
            name: 'LEISURE SPORT CLUBHOUSE UNISEX JUMPER IN BLACK',
            image: 'img/black.jpg',
            points_cost: 2000
        }
    ];
    
    displayProducts(fallbackProducts);
}

function loadUserPoints() {
    const token = localStorage.getItem('auth_token');
    
    return fetch(`${API_BASE_URL}/profile`, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.user) {
            userPoints = data.data.user.points;
            updatePointsDisplay(userPoints);
            console.log('User points loaded:', userPoints);
            return userPoints;
        }
        throw new Error('Failed to load user points');
    })
    .catch(error => {
        console.error('Error loading user points:', error);
        userPoints = 0;
        return 0;
    });
}

function updatePointsDisplay(points) {
    const pointsElements = document.querySelectorAll('.user-points');
    pointsElements.forEach(element => {
        element.textContent = points;
    });
    userPoints = points; // Update global variable
}

function displayProducts(products) {
    const productsContainer = document.querySelector('.products') || document.getElementById('products-container');
    if (!productsContainer) {
        console.error('Products container not found');
        return;
    }
    
    console.log('Displaying products with user points:', userPoints);
    
    const token = localStorage.getItem('auth_token');
    
    productsContainer.innerHTML = products.map(product => {
        const canAfford = userPoints >= product.points_cost;
        const lockIcon = canAfford ? '🔓' : '🔒';
        const buttonClass = canAfford ? '' : ' style="opacity: 0.6;"';
        
        return `
            <div class="product">
                <img src="${product.image}" alt="${product.name}"/>
                <p>${product.name}</p>
                <p class="price">Points: ${product.points_cost}</p>
                ${token ? 
                    `<button onclick="redeemProduct(${product.id})" title="${canAfford ? 'Redeem for ' + product.points_cost + ' points' : 'Insufficient points - need ' + product.points_cost + ' points'}"${buttonClass}>
                        ${lockIcon}${product.points_cost}
                    </button>` :
                    `<button disabled title="Login to redeem">🔒${product.points_cost}</button>`
                }
            </div>
        `;
    }).join('');
}

function redeemProduct(productId) {
    const token = localStorage.getItem('auth_token');
    
    if (!token) {
        alert('Please login to redeem products');
        window.location.href = 'login.html';
        return;
    }
    
    if (!confirm('Are you sure you want to redeem this product?')) {
        return;
    }
    
    fetch(`${API_BASE_URL}/products/${productId}/redeem`, {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Product redeemed successfully! Remaining points: ${data.data.remaining_points}`);
            updatePointsDisplay(data.data.remaining_points);
            // Refresh the products display with updated points
            loadProducts();
        } else {
            alert(data.message || 'Failed to redeem product');
        }
    })
    .catch(error => {
        console.error('Error redeeming product:', error);
        alert('Failed to redeem product. Please try again.');
    });
}
