# 🚀 Quick Setup Guide - TeddyLove Website

## Step-by-Step Installation

### 1️⃣ Prerequisites Check

**Required Software:**
- ✅ PHP 7.4 or higher
- ✅ Web Server (XAMPP, WAMP, MAMP, or Apache/Nginx)
- ✅ Modern web browser

**Check PHP Version:**
```bash
php -v
```

### 2️⃣ Installation Steps

#### Option A: Using XAMPP (Recommended for Beginners)

1. **Download & Install XAMPP**
   - Download from: https://www.apachefriends.org/
   - Install and start Apache

2. **Place Project Files**
   ```
   Copy the entire project folder to:
   C:\xampp\htdocs\teddylove\  (Windows)
   /Applications/XAMPP/htdocs/teddylove/  (Mac)
   /opt/lampp/htdocs/teddylove/  (Linux)
   ```

3. **Access Website**
   - Open browser: `http://localhost/teddylove/`

#### Option B: Using Built-in PHP Server (Quick Testing)

1. **Navigate to Project**
   ```bash
   cd path/to/teddylove
   ```

2. **Start PHP Server**
   ```bash
   php -S localhost:8000
   ```

3. **Access Website**
   - Open browser: `http://localhost:8000/`

### 3️⃣ Add Product Images

**IMPORTANT**: The website needs images to display products properly.

1. **Create images folder** (if not exists):
   ```
   assets/images/
   ```

2. **Add these images**:
   - `teddy1.jpg` - Classic Brown Teddy
   - `teddy2.jpg` - Pink Heart Teddy
   - `teddy3.jpg` - Giant Cuddle Bear
   - `teddy4.jpg` - Baby Blue Teddy
   - `teddy5.jpg` - Luxury White Bear
   - `teddy6.jpg` - Mini Teddy Set
   - `about.jpg` - About section image

3. **Quick Image Solution** (for testing):
   
   Download free teddy bear images from:
   - **Unsplash**: https://unsplash.com/s/photos/teddy-bear
   - **Pexels**: https://www.pexels.com/search/teddy%20bear/
   - **Pixabay**: https://pixabay.com/images/search/teddy%20bear/

   Or use placeholder images temporarily:
   ```
   https://via.placeholder.com/800x800/ff6b9d/ffffff?text=Teddy+1
   ```

### 4️⃣ Verify Installation

**Check these URLs work:**
- ✅ Homepage: `http://localhost/teddylove/`
- ✅ Cart Handler: `http://localhost/teddylove/cart-handler.php` (should show JSON)
- ✅ CSS loads: Check if styling appears
- ✅ JavaScript works: Try adding items to cart

### 5️⃣ Test Shopping Cart

1. Click "Add to Cart" on any product
2. Cart count should increase
3. Click cart icon to view sidebar
4. Test quantity increase/decrease
5. Test remove item
6. Verify total price updates

### 6️⃣ Troubleshooting

#### Problem: "Session not working"
**Solution:**
```php
// Check php.ini has:
session.save_path = "/tmp"
session.auto_start = 0
```

#### Problem: "Images not showing"
**Solution:**
- Verify images exist in `assets/images/`
- Check file names match exactly (case-sensitive)
- Ensure proper file permissions (755 for folders, 644 for files)

#### Problem: "Cart not updating"
**Solution:**
- Check browser console for JavaScript errors (F12)
- Verify `cart-handler.php` is accessible
- Clear browser cache and cookies

#### Problem: "Styling not applied"
**Solution:**
- Check `assets/css/style.css` exists
- Verify path in `index.php` is correct
- Clear browser cache (Ctrl+F5)

#### Problem: "PHP errors showing"
**Solution:**
```php
// For production, add to top of index.php:
error_reporting(0);
ini_set('display_errors', 0);

// For development, use:
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### 7️⃣ Customization Quick Start

#### Change Website Name
Edit `index.php`:
```php
<title>Your Store Name - Premium Teddy Bears</title>
<div class="logo">
    <span>Your Store Name</span>
</div>
```

#### Change Colors
Edit `assets/css/style.css`:
```css
:root {
    --primary-color: #your-color;
    --secondary-color: #your-color;
}
```

#### Add More Products
Edit `index.php` - `$products` array:
```php
$products = [
    [
        'id' => 7,  // Unique ID
        'name' => 'New Teddy',
        'price' => 39.99,
        'image' => 'assets/images/teddy7.jpg',
        'description' => 'Description here'
    ]
];
```

### 8️⃣ Going Live (Production)

**Before deploying to live server:**

1. **Security Hardening**:
   ```php
   // Disable error display
   error_reporting(0);
   ini_set('display_errors', 0);
   
   // Use HTTPS only
   // Add to .htaccess:
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

2. **Update Contact Info**:
   - Change email, phone, address in `index.php`
   - Update social media links

3. **Add Real Images**:
   - Replace all placeholder images
   - Optimize images (compress to <500KB)

4. **Test Everything**:
   - Test on multiple browsers
   - Test on mobile devices
   - Test cart functionality
   - Test form submissions

5. **SEO Optimization**:
   - Update meta descriptions
   - Add Google Analytics
   - Submit sitemap to Google

### 9️⃣ Performance Optimization

**Image Optimization:**
```bash
# Use tools like:
- TinyPNG (https://tinypng.com/)
- ImageOptim (Mac)
- RIOT (Windows)
```

**Enable Caching** (add to .htaccess):
```apache
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
</IfModule>
```

### 🔟 Next Steps

**Recommended Enhancements:**
1. Add database (MySQL) for products
2. Implement payment gateway (Stripe/PayPal)
3. Add user authentication
4. Create admin panel
5. Add email notifications
6. Implement order tracking

### 📞 Need Help?

**Common Resources:**
- PHP Documentation: https://www.php.net/docs.php
- Stack Overflow: https://stackoverflow.com/
- MDN Web Docs: https://developer.mozilla.org/

**Check the README.md** for more detailed information.

---

## ✅ Quick Checklist

- [ ] PHP installed and working
- [ ] Web server running
- [ ] Project files in correct location
- [ ] Images added to assets/images/
- [ ] Website accessible in browser
- [ ] Cart functionality working
- [ ] Responsive design tested
- [ ] Contact information updated
- [ ] Colors customized (optional)
- [ ] Ready to show client! 🎉

---

**Congratulations! Your TeddyLove website is ready! 🧸❤️**
