# 🖼️ Image Guide - Teddy Bear Photos

## ✅ Hero Section Image Updated!

Hero section mein ab **cute teddy bear** ka photo hai instead of building!

---

## 📸 **Current Image URLs**

### **Hero Section:**
```
https://images.unsplash.com/photo-1530325553241-4f6e7690cf36?w=600&h=600&fit=crop&q=80
```
- Cute brown teddy bear
- Perfect for hero section
- High quality
- Optimized size

---

## 🎨 **Alternative Teddy Bear Images**

Agar aap image change karna chahte ho, to ye URLs use kar sakte ho:

### **Option 1 - Classic Brown Teddy:**
```
https://images.unsplash.com/photo-1560114928-40f1f1eb26a0?w=600&h=600&fit=crop&q=80
```

### **Option 2 - Pink Teddy with Heart:**
```
https://images.unsplash.com/photo-1563291074-2bf8677ac0e5?w=600&h=600&fit=crop&q=80
```

### **Option 3 - White Teddy Bear:**
```
https://images.unsplash.com/photo-1551361415-69c87624334f?w=600&h=600&fit=crop&q=80
```

### **Option 4 - Teddy with Bow:**
```
https://images.unsplash.com/photo-1519120944692-1a8d8cfc107f?w=600&h=600&fit=crop&q=80
```

---

## 📁 **Using Your Own Images**

Agar aap apni teddy bear images use karna chahte ho:

### **Step 1: Add Images to Folder**
```
assets/images/
├── hero-teddy.jpg          (Hero section)
├── teddy1.jpg              (Product 1)
├── teddy2.jpg              (Product 2)
├── teddy3.jpg              (Product 3)
├── teddy4.jpg              (Product 4)
├── teddy5.jpg              (Product 5)
├── teddy6.jpg              (Product 6)
└── about.jpg               (About section)
```

### **Step 2: Update HTML**

**For Hero Section:**
```html
<img src="assets/images/hero-teddy.jpg" alt="Premium Teddy Bear" class="hero-teddy">
```

**For Products (in script.js):**
```javascript
const products = [
    {
        id: 1,
        name: 'Classic Brown Teddy',
        price: 29.99,
        image: 'assets/images/teddy1.jpg',  // Change this
        description: '...',
        category: 'classic'
    },
    // ... more products
];
```

---

## 🎯 **Image Requirements**

### **Hero Section Image:**
- **Size**: 600x600px (minimum)
- **Format**: JPG or PNG
- **Quality**: High resolution
- **Subject**: Single teddy bear, clear background
- **Style**: Professional product photo

### **Product Images:**
- **Size**: 800x800px (recommended)
- **Format**: JPG or PNG
- **Quality**: High resolution
- **Background**: White or clean
- **Lighting**: Good, even lighting

### **About Section Image:**
- **Size**: 800x800px
- **Format**: JPG or PNG
- **Subject**: Teddy bears or workshop/store

---

## 🔧 **How to Change Images**

### **Method 1: Using Unsplash URLs (Current)**
1. Open `index.html`
2. Find the hero image line:
   ```html
   <img src="https://images.unsplash.com/photo-1530325553241-4f6e7690cf36?w=600&h=600&fit=crop&q=80" ...>
   ```
3. Replace URL with any option above

### **Method 2: Using Local Images**
1. Add your images to `assets/images/` folder
2. Update `index.html`:
   ```html
   <img src="assets/images/hero-teddy.jpg" ...>
   ```
3. Update `assets/js/script.js` for product images

---

## 📊 **Image Optimization Tips**

### **For Best Performance:**

1. **Compress Images:**
   - Use TinyPNG.com
   - Or Squoosh.app
   - Target: < 200KB per image

2. **Correct Dimensions:**
   - Hero: 600x600px
   - Products: 800x800px
   - About: 800x800px

3. **Format:**
   - Use JPG for photos
   - Use PNG for transparency
   - Use WebP for best compression

4. **Quality:**
   - JPG: 80-85% quality
   - PNG: Optimized
   - WebP: 80% quality

---

## 🎨 **Image Editing Recommendations**

### **Free Tools:**
- **Canva** - Easy editing
- **Photopea** - Photoshop alternative
- **Remove.bg** - Background removal
- **TinyPNG** - Compression

### **What to Edit:**
1. **Crop** to square (1:1 ratio)
2. **Remove** distracting backgrounds
3. **Adjust** brightness/contrast
4. **Add** subtle shadow if needed
5. **Compress** for web

---

## 🖼️ **Current Image Locations**

### **In HTML:**
```html
<!-- Hero Section -->
Line ~135: <img src="..." class="hero-teddy">

<!-- About Section -->
Line ~200: <img src="..." alt="About TeddyLove">
```

### **In JavaScript:**
```javascript
// Product Images
File: assets/js/script.js
Lines 10-60: products array with image URLs
```

---

## 🚀 **Quick Image Swap**

### **To Change Hero Image Right Now:**

1. Open `index.html`
2. Find line with `hero-teddy`
3. Replace URL with one of these:

**Cute Brown Teddy:**
```
https://images.unsplash.com/photo-1530325553241-4f6e7690cf36?w=600&h=600&fit=crop&q=80
```

**Pink Teddy:**
```
https://images.unsplash.com/photo-1560114928-40f1f1eb26a0?w=600&h=600&fit=crop&q=80
```

**White Teddy:**
```
https://images.unsplash.com/photo-1551361415-69c87624334f?w=600&h=600&fit=crop&q=80
```

---

## 💡 **Pro Tips**

1. **Consistency**: Use similar style for all product images
2. **Background**: White or transparent works best
3. **Lighting**: Bright, even lighting
4. **Angle**: Slight angle looks more professional
5. **Size**: Keep all images same dimensions

---

## 📝 **Image Checklist**

- [x] Hero section has teddy bear image
- [ ] All product images are teddies
- [ ] About section image updated
- [ ] All images optimized
- [ ] All images same style
- [ ] Images load fast
- [ ] Images look professional

---

## 🎉 **Current Status**

✅ **Hero Section**: Teddy bear image added!
⚠️ **Product Images**: Using placeholder URLs (can be updated)
⚠️ **About Image**: Using placeholder URL (can be updated)

---

## 🔄 **Next Steps**

1. **Test Current Image**: Open `index.html` and check hero section
2. **Add Your Images**: If you have teddy photos, add to `assets/images/`
3. **Update URLs**: Change image paths in HTML and JS
4. **Optimize**: Compress images for faster loading
5. **Test**: Check all images load correctly

---

**🎊 Hero Image Updated Successfully! ✅**

**Ab hero section mein cute teddy bear dikhega! 🧸**

**Made with ❤️ - TeddyLove**
