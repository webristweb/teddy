<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Premium teddy bears for all occasions. Shop our collection of soft, cuddly teddy bears with fast shipping.">
    <meta name="keywords" content="teddy bears, stuffed animals, gifts, plush toys">
    <meta name="author" content="TeddyLove">
    <meta name="theme-color" content="#ff6b9d">
    <title>TeddyLove - Premium Teddy Bears for Every Occasion</title>
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🧸</text></svg>">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-heart"></i>
                    <span>TeddyLove</span>
                </div>
                <nav class="nav" id="mainNav">
                    <a href="#home" class="nav-link active">Home</a>
                    <a href="#products" class="nav-link">Products</a>
                    <a href="#about" class="nav-link">About</a>
                    <a href="#contact" class="nav-link">Contact</a>
                </nav>
                <div class="header-actions">
                    <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="cart-icon" onclick="toggleCart()" role="button" tabindex="0" aria-label="Shopping cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-background">
            <div class="hero-shape hero-shape-1"></div>
            <div class="hero-shape hero-shape-2"></div>
            <div class="hero-shape hero-shape-3"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">✨ Premium Quality Since 2015</div>
                <h1 class="hero-title">Find Your Perfect<br><span class="gradient-text">Cuddle Companion</span></h1>
                <p class="hero-subtitle">Premium handcrafted teddy bears that bring joy, comfort, and endless smiles to your loved ones</p>
                <div class="hero-buttons">
                    <a href="#products" class="btn btn-primary">
                        <span>Shop Now</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#about" class="btn btn-secondary">
                        <span>Learn More</span>
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div class="stat-label">Happy Customers</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Teddy Designs</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.9★</div>
                        <div class="stat-label">Customer Rating</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">🧸 Our Collection</span>
                <h2>Discover Our Adorable<br><span class="gradient-text">Teddy Bears</span></h2>
                <p>Each teddy is handcrafted with love and premium materials for lasting memories</p>
            </div>
            
            <!-- Product Filter -->
            <div class="product-filters">
                <button class="filter-btn active" data-filter="all">All Teddies</button>
                <button class="filter-btn" data-filter="classic">Classic</button>
                <button class="filter-btn" data-filter="premium">Premium</button>
                <button class="filter-btn" data-filter="mini">Mini</button>
            </div>
            
            <div class="products-grid" id="productsGrid">
                <!-- Products will be loaded by JavaScript -->
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-image">
                    <div class="about-image-wrapper">
                        <img src="https://images.unsplash.com/photo-1530325553241-4f6e7690cf36?w=800&h=800&fit=crop" alt="About TeddyLove" loading="lazy">
                        <div class="about-badge">
                            <div class="badge-icon">🏆</div>
                            <div class="badge-text">
                                <strong>10+ Years</strong>
                                <span>of Excellence</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-text">
                    <span class="section-badge">💝 About Us</span>
                    <h2>Why Choose<br><span class="gradient-text">TeddyLove?</span></h2>
                    <p class="about-description">We've been crafting premium teddy bears for over a decade, bringing smiles to faces worldwide. Each teddy is made with exceptional care, premium materials, and lots of love.</p>
                    
                    <div class="features-grid">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-gem"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Premium Quality</h4>
                                <p>Only the finest materials for lasting softness</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Handcrafted Love</h4>
                                <p>Each teddy made with care and attention</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Safe & Certified</h4>
                                <p>100% safe for all ages, certified quality</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-shipping-fast"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Fast Delivery</h4>
                                <p>Quick and secure worldwide shipping</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="#products" class="btn btn-primary">
                        <span>Shop Our Collection</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">💬 Testimonials</span>
                <h2>What Our Customers<br><span class="gradient-text">Are Saying</span></h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"The quality is amazing! My daughter absolutely loves her pink teddy. It's so soft and well-made. Highly recommend!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">👩</div>
                        <div class="author-info">
                            <strong>Sarah Johnson</strong>
                            <span>Verified Buyer</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"Perfect gift for my girlfriend! The giant cuddle bear exceeded expectations. Fast shipping and excellent customer service."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">👨</div>
                        <div class="author-info">
                            <strong>Michael Chen</strong>
                            <span>Verified Buyer</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="testimonial-text">"I've ordered multiple teddies for my grandchildren. Each one is beautifully crafted and brings so much joy!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">👵</div>
                        <div class="author-info">
                            <strong>Emma Williams</strong>
                            <span>Verified Buyer</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">📧 Contact Us</span>
                <h2>Get In Touch<br><span class="gradient-text">With Us</span></h2>
                <p>Have questions? We'd love to hear from you!</p>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Visit Us</h4>
                            <p>123 Teddy Street<br>Bear City, TC 12345</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Call Us</h4>
                            <p>+1 (555) 123-4567<br>Mon-Fri, 9AM-6PM</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email Us</h4>
                            <p>hello@teddylove.com<br>support@teddylove.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Working Hours</h4>
                            <p>Monday - Friday: 9AM - 6PM<br>Saturday: 10AM - 4PM</p>
                        </div>
                    </div>
                </div>
                <form class="contact-form" onsubmit="handleContactForm(event)">
                    <div class="form-group">
                        <input type="text" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" placeholder="Phone Number (Optional)">
                    </div>
                    <div class="form-group">
                        <textarea placeholder="Your Message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        <span>Send Message</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section footer-brand">
                    <div class="footer-logo">
                        <i class="fas fa-heart"></i>
                        <span>TeddyLove</span>
                    </div>
                    <p>Spreading joy and comfort, one teddy at a time. Premium handcrafted teddy bears since 2015.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Shop</h4>
                    <ul>
                        <li><a href="#products">All Products</a></li>
                        <li><a href="#products">Classic Teddies</a></li>
                        <li><a href="#products">Premium Collection</a></li>
                        <li><a href="#products">Mini Teddies</a></li>
                        <li><a href="#products">Gift Sets</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Newsletter</h4>
                    <p>Subscribe for exclusive offers and updates!</p>
                    <form class="newsletter-form" onsubmit="handleNewsletter(event)">
                        <input type="email" placeholder="Enter your email" required aria-label="Email for newsletter">
                        <button type="submit" aria-label="Subscribe">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                    <div class="payment-methods">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-paypal"></i>
                        <i class="fab fa-cc-amex"></i>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 TeddyLove. All rights reserved. Made with <i class="fas fa-heart"></i> by TeddyLove Team</p>
            </div>
        </div>
    </footer>

    <!-- Shopping Cart Sidebar -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>Shopping Cart</h3>
            <button class="close-cart" onclick="toggleCart()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="cart-items" id="cartItems">
            <!-- Cart items will be loaded here -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">$0.00</span>
            </div>
            <button class="btn btn-primary btn-checkout" onclick="checkout()">
                Proceed to Checkout
            </button>
        </div>
    </div>

    <!-- Cart Overlay -->
    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

    <!-- Notification Toast -->
    <div class="toast" id="toast"></div>

    <script src="assets/js/script.js"></script>
</body>
</html>
