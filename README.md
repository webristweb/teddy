# TeddyLove - Professional E-commerce Website

A modern, responsive e-commerce website for selling teddy bears with full shopping cart functionality.

## 🎯 Features

- **Modern & Attractive Design**: Clean, professional UI with smooth animations
- **Fully Responsive**: Works perfectly on desktop, tablet, and mobile devices
- **Shopping Cart**: Add to cart, update quantities, remove items
- **Session Management**: Cart persists across page refreshes
- **Security**: XSS protection, SQL injection prevention, input sanitization
- **SEO Optimized**: Proper meta tags, semantic HTML, accessibility features
- **Performance**: Lazy loading images, optimized CSS/JS
- **Cross-browser Compatible**: Works on all modern browsers

## 📁 Project Structure

```
teddylove/
├── index.php              # Main homepage
├── cart-handler.php       # Backend cart operations (AJAX)
├── assets/
│   ├── css/
│   │   └── style.css     # Main stylesheet
│   ├── js/
│   │   └── script.js     # JavaScript functionality
│   └── images/           # Product images (add your images here)
│       ├── teddy1.jpg
│       ├── teddy2.jpg
│       ├── teddy3.jpg
│       ├── teddy4.jpg
│       ├── teddy5.jpg
│       ├── teddy6.jpg
│       └── about.jpg
└── README.md             # This file
```

## 🚀 Installation

1. **Requirements**:
   - PHP 7.4 or higher
   - Web server (Apache/Nginx)
   - Modern web browser

2. **Setup**:
   ```bash
   # Clone or download the project
   # Place it in your web server directory (htdocs/www)
   
   # Make sure PHP sessions are enabled in php.ini
   session.save_path = "/tmp"
   ```

3. **Add Product Images**:
   - Create the `assets/images/` directory
   - Add teddy bear images named: `teddy1.jpg` through `teddy6.jpg`
   - Add an `about.jpg` image for the about section
   - Recommended image size: 800x800px for products

4. **Access**:
   - Open your browser and navigate to: `http://localhost/teddylove/`

## 🎨 Customization

### Change Colors
Edit CSS variables in `assets/css/style.css`:
```css
:root {
    --primary-color: #ff6b9d;    /* Main brand color */
    --secondary-color: #c44569;  /* Secondary color */
    --accent-color: #ffa07a;     /* Accent color */
}
```

### Add/Edit Products
Edit the `$products` array in `index.php`:
```php
$products = [
    [
        'id' => 1,
        'name' => 'Your Product Name',
        'price' => 29.99,
        'image' => 'assets/images/your-image.jpg',
        'description' => 'Product description'
    ],
    // Add more products...
];
```

### Modify Contact Information
Update the contact section in `index.php`:
- Address
- Phone number
- Email
- Social media links

## 🔒 Security Features

- **Input Sanitization**: All user inputs are sanitized
- **XSS Protection**: HTML special characters are escaped
- **Session Security**: Secure session handling
- **Type Validation**: Strict type checking for all data
- **SQL Injection Prevention**: Prepared statements ready (when database is added)

## 📱 Responsive Breakpoints

- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Icons**: Font Awesome 6.4.0
- **Design**: Custom CSS with CSS Grid & Flexbox

## 🎯 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Opera (latest)

## 📈 Future Enhancements

- [ ] Database integration (MySQL/PostgreSQL)
- [ ] User authentication & registration
- [ ] Payment gateway integration (Stripe/PayPal)
- [ ] Order management system
- [ ] Product reviews & ratings
- [ ] Wishlist functionality
- [ ] Email notifications
- [ ] Admin dashboard
- [ ] Product search & filters
- [ ] Multiple product images

## 🤝 Support

For issues or questions:
- Email: hello@teddylove.com
- Phone: +1 (555) 123-4567

## 📄 License

This project is created for educational and commercial use.

---

**Made with ❤️ by a Senior Full-Stack Developer**
