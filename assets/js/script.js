/**
 * TeddyLove - Modern E-commerce JavaScript
 * Pure HTML/CSS/JS with localStorage
 */

// Product Data
const products = [
    {
        id: 1,
        name: 'Classic Brown Teddy',
        price: 29.99,
        image: 'teddy/image1.png',
        description: 'Soft and cuddly classic brown teddy bear, perfect for all ages',
        category: 'classic'
    },
    {
        id: 2,
        name: 'Pink Heart Teddy',
        price: 34.99,
        image: 'teddy/image2.png',
        description: 'Adorable pink teddy with heart, ideal for expressing love',
        category: 'classic'
    },
    {
        id: 3,
        name: 'Giant Cuddle Bear',
        price: 59.99,
        image: 'teddy/image3.png',
        description: 'Extra large teddy bear for maximum cuddles and comfort',
        category: 'premium'
    },
    {
        id: 4,
        name: 'Baby Blue Teddy',
        price: 24.99,
        image: 'teddy/image4.png',
        description: 'Gentle baby blue teddy, perfect gift for newborns',
        category: 'classic'
    },
    {
        id: 5,
        name: 'Luxury White Bear',
        price: 44.99,
        image: 'teddy/image.png',
        description: 'Premium white teddy bear with silk ribbon',
        category: 'premium'
    },
    {
        id: 6,
        name: 'Mini Teddy Set',
        price: 19.99,
        image: 'teddy/image1.png',
        description: 'Set of 3 mini teddy bears in assorted colors',
        category: 'mini'
    }
];

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
    loadCart();
    initSmoothScroll();
    initAnimations();
    initMobileMenu();
    initScrollToTop();
    initProductFilters();
    initCounterAnimation();
});

// ==================== PRODUCT DISPLAY ====================

function loadProducts(filter = 'all') {
    const productsGrid = document.getElementById('productsGrid');
    const filteredProducts = filter === 'all' 
        ? products 
        : products.filter(p => p.category === filter);
    
    productsGrid.innerHTML = filteredProducts.map(product => `
        <div class="product-card" data-category="${product.category}">
            <div class="product-badge">New</div>
            <div class="product-image">
                <img src="${product.image}" alt="${product.name}" loading="lazy">
                <div class="product-overlay">
                    <button class="btn-quick-view" onclick="quickView(${product.id})">
                        <i class="fas fa-eye"></i> Quick View
                    </button>
                </div>
            </div>
            <div class="product-info">
                <h3 class="product-name">${product.name}</h3>
                <p class="product-description">${product.description}</p>
                <div class="product-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <span>(128)</span>
                </div>
                <div class="product-footer">
                    <span class="product-price">$${product.price.toFixed(2)}</span>
                    <button class="btn btn-add-cart" onclick="addToCart(${product.id})">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
    `).join('');
    
    // Trigger animations
    setTimeout(() => initAnimations(), 100);
}

// ==================== CART FUNCTIONALITY ====================

function getCart() {
    return JSON.parse(localStorage.getItem('teddyCart') || '[]');
}

function saveCart(cart) {
    localStorage.setItem('teddyCart', JSON.stringify(cart));
}

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    let cart = getCart();
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: product.price,
            image: product.image,
            quantity: 1
        });
    }
    
    saveCart(cart);
    loadCart();
    showToast('Product added to cart!', 'success');
}

function removeFromCart(productId) {
    let cart = getCart();
    cart = cart.filter(item => item.id !== productId);
    saveCart(cart);
    loadCart();
    showToast('Product removed from cart', 'success');
}

function updateQuantity(productId, quantity) {
    if (quantity < 1) return;
    
    let cart = getCart();
    const item = cart.find(item => item.id === productId);
    if (item) {
        item.quantity = quantity;
        saveCart(cart);
        loadCart();
    }
}

function loadCart() {
    const cart = getCart();
    const cartItemsContainer = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartCount = document.getElementById('cartCount');
    
    // Update cart count
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    cartCount.textContent = totalItems;
    
    // Update cart count animation
    if (totalItems > 0) {
        cartCount.style.transform = 'scale(1.3)';
        setTimeout(() => {
            cartCount.style.transform = 'scale(1)';
        }, 200);
    }
    
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div class="cart-empty">
                <i class="fas fa-shopping-cart"></i>
                <p>Your cart is empty</p>
                <a href="#products" class="btn btn-primary" onclick="toggleCart()">Start Shopping</a>
            </div>
        `;
        cartTotal.textContent = '$0.00';
        return;
    }
    
    let total = 0;
    let html = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        total += itemTotal;
        
        html += `
            <div class="cart-item">
                <div class="cart-item-image">
                    <img src="${item.image}" alt="${item.name}">
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                    <div class="cart-item-quantity">
                        <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity - 1})">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span>${item.quantity}</span>
                        <button class="qty-btn" onclick="updateQuantity(${item.id}, ${item.quantity + 1})">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
                <button class="cart-item-remove" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
    });
    
    cartItemsContainer.innerHTML = html;
    cartTotal.textContent = '$' + total.toFixed(2);
}

function toggleCart() {
    const cartSidebar = document.getElementById('cartSidebar');
    const cartOverlay = document.getElementById('cartOverlay');
    
    cartSidebar.classList.toggle('active');
    cartOverlay.classList.toggle('active');
    
    if (cartSidebar.classList.contains('active')) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
}

function checkout() {
    const cart = getCart();
    if (cart.length === 0) {
        showToast('Your cart is empty!', 'error');
        return;
    }
    showToast('Checkout functionality coming soon!', 'success');
}

// ==================== UI INTERACTIONS ====================

function quickView(productId) {
    const product = products.find(p => p.id === productId);
    if (product) {
        showToast(`Quick view: ${product.name}`, 'success');
    }
}

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast show ' + type;
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

function handleContactForm(event) {
    event.preventDefault();
    showToast('Thank you! We will get back to you soon.', 'success');
    event.target.reset();
}

function handleNewsletter(event) {
    event.preventDefault();
    showToast('Successfully subscribed to newsletter!', 'success');
    event.target.reset();
}

// ==================== ANIMATIONS & EFFECTS ====================

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Update active nav link
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    if (this.classList.contains('nav-link')) {
                        this.classList.add('active');
                    }
                }
            }
        });
    });
}

function initAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.product-card, .feature-item, .testimonial-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
}

function initMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
            const icon = mobileMenuBtn.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }
}

function initScrollToTop() {
    const scrollBtn = document.getElementById('scrollToTop');
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });
    
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

function initProductFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            const filter = btn.getAttribute('data-filter');
            loadProducts(filter);
        });
    });
}

// ==================== HEADER SCROLL EFFECT ====================

let lastScroll = 0;
window.addEventListener('scroll', () => {
    const header = document.querySelector('.header');
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 100) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
    
    lastScroll = currentScroll;
});

// ==================== KEYBOARD ACCESSIBILITY ====================

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const cartSidebar = document.getElementById('cartSidebar');
        if (cartSidebar.classList.contains('active')) {
            toggleCart();
        }
    }
});

// ==================== COUNTER ANIMATION ====================

function initCounterAnimation() {
    const counters = document.querySelectorAll('.stat-number[data-count]');
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current).toLocaleString() + '+';
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target.toLocaleString() + '+';
            }
        };
        
        updateCounter();
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
}

// ==================== CONTACT FORM ENHANCEMENTS ====================

// Character counter for textarea
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('contact-message');
    const charCount = document.querySelector('.char-count');
    
    if (textarea && charCount) {
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            const maxLength = 500;
            charCount.textContent = `${length} / ${maxLength}`;
            
            if (length > maxLength) {
                charCount.style.color = 'var(--error)';
                this.value = this.value.substring(0, maxLength);
            } else if (length > maxLength * 0.9) {
                charCount.style.color = 'var(--accent-color)';
            } else {
                charCount.style.color = 'var(--gray)';
            }
        });
    }
});

// Enhanced form submission
function handleContactForm(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('.btn-submit');
    const successMessage = document.getElementById('formSuccessMessage');
    const btnIcon = submitBtn.querySelector('i');
    const btnText = submitBtn.querySelector('span');
    
    // Add loading state
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
    btnIcon.style.display = 'none';
    btnText.textContent = 'Sending...';
    
    // Simulate form submission
    setTimeout(() => {
        submitBtn.classList.remove('loading');
        submitBtn.disabled = false;
        btnIcon.style.display = 'inline-block';
        btnText.textContent = 'Send Message';
        
        // Show success message
        successMessage.classList.add('show');
        
        // Hide form temporarily
        form.style.opacity = '0.5';
        form.style.pointerEvents = 'none';
        
        showToast('Thank you! We\'ll get back to you within 24 hours.', 'success');
        
        // Reset form after delay
        setTimeout(() => {
            form.reset();
            successMessage.classList.remove('show');
            form.style.opacity = '1';
            form.style.pointerEvents = 'auto';
            
            // Reset character counter
            const charCount = document.querySelector('.char-count');
            if (charCount) {
                charCount.textContent = '0 / 500';
                charCount.style.color = 'var(--gray)';
            }
        }, 4000);
    }, 2000);
}

// Input animations
document.querySelectorAll('.modern-contact-form input, .modern-contact-form select, .modern-contact-form textarea').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
        if (!this.value) {
            this.parentElement.classList.remove('focused');
        }
    });
    
    // Add floating label effect
    input.addEventListener('input', function() {
        if (this.value) {
            this.parentElement.classList.add('has-value');
        } else {
            this.parentElement.classList.remove('has-value');
        }
    });
});
