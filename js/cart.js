// Cart-specific JavaScript functionality

// Update cart quantity
function updateCartQuantity(productId, change) {
    fetch('/884/cart/update.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&change=${change}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload to update totals
        } else {
            showNotification(data.message || 'Failed to update cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'error');
    });
}

// Remove item from cart
function removeFromCart(productId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        const cartItem = document.querySelector(`[data-product-id="${productId}"]`);
        
        fetch('/884/cart/remove.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Animate item removal
                cartItem.style.opacity = '0';
                cartItem.style.transform = 'translateX(-100%)';
                
                setTimeout(() => {
                    location.reload(); // Reload to update totals
                }, 300);
                
                updateCartCount(data.cart_count);
                showNotification('Item removed from cart', 'success');
            } else {
                showNotification(data.message || 'Failed to remove item', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred', 'error');
        });
    }
}

// Apply coupon code
function applyCoupon() {
    const couponCode = document.getElementById('coupon-code').value.trim();
    
    if (!couponCode) {
        showNotification('Please enter a coupon code', 'warning');
        return;
    }
    
    fetch('/884/cart/apply-coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `coupon_code=${encodeURIComponent(couponCode)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload to show discount
        } else {
            showNotification(data.message || 'Invalid coupon code', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'error');
    });
}

// Save for later functionality
function saveForLater(productId) {
    fetch('/884/cart/save-for-later.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Item saved for later', 'success');
            location.reload();
        } else {
            showNotification(data.message || 'Failed to save item', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'error');
    });
}

// Estimate shipping
function estimateShipping() {
    const zipcode = document.getElementById('shipping-zipcode').value.trim();
    
    if (!zipcode) {
        showNotification('Please enter your ZIP code', 'warning');
        return;
    }
    
    // Simulate shipping estimation
    const estimateElement = document.getElementById('shipping-estimate');
    if (estimateElement) {
        estimateElement.innerHTML = `
            <div class="shipping-options">
                <div class="shipping-option">
                    <strong>Standard Delivery</strong>
                    <span>Rs. 50 - 5-7 business days</span>
                </div>
                <div class="shipping-option">
                    <strong>Express Delivery</strong>
                    <span>Rs. 150 - 2-3 business days</span>
                </div>
                <div class="shipping-option">
                    <strong>Next Day Delivery</strong>
                    <span>Rs. 300 - 1 business day</span>
                </div>
            </div>
        `;
    }
    
    showNotification('Shipping options updated', 'success');
}

// Update shipping method
function updateShippingMethod(method, cost) {
    // This would update the shipping cost in the cart summary
    const shippingElement = document.querySelector('.shipping-cost');
    if (shippingElement) {
        shippingElement.textContent = cost > 0 ? `Rs. ${cost.toFixed(2)}` : 'Free';
    }
    
    // Recalculate total
    recalculateTotal();
}

// Recalculate cart total
function recalculateTotal() {
    const subtotal = parseFloat(document.querySelector('.subtotal-amount').textContent.replace('Rs. ', '').replace(',', ''));
    const shipping = parseFloat(document.querySelector('.shipping-cost').textContent.replace('Rs. ', '').replace(',', '') || 0);
    const tax = subtotal * 0.18;
    const total = subtotal + shipping + tax;
    
    document.querySelector('.total-amount').textContent = `Rs. ${total.toFixed(2)}`;
}

// Mini cart functionality (for header cart icon)
function showMiniCart() {
    // This would show a dropdown mini cart
    console.log('Mini cart functionality');
}

// Quick add to cart from product listings
function quickAddToCart(productId, productName) {
    addToCart(productId, 1);
}

// Cart persistence (for guest users)
function saveCartToLocalStorage() {
    // This would save cart to localStorage for guest users
    const cart = getCurrentCart();
    localStorage.setItem('guest_cart', JSON.stringify(cart));
}

function loadCartFromLocalStorage() {
    // This would load cart from localStorage for guest users
    const cart = localStorage.getItem('guest_cart');
    return cart ? JSON.parse(cart) : {};
}

function getCurrentCart() {
    // Get current cart state
    const cartItems = document.querySelectorAll('.cart-item');
    const cart = {};
    
    cartItems.forEach(item => {
        const productId = item.getAttribute('data-product-id');
        const quantity = parseInt(item.querySelector('.quantity').textContent);
        cart[productId] = quantity;
    });
    
    return cart;
}

// Initialize cart animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate cart items on load
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.1}s`;
        item.classList.add('animate-slide-up');
    });
});