# Munnar Galaxy Homestay — WordPress Theme

## 📦 Theme Package Contents

```
munnar-galaxy-theme/
├── style.css               ← Theme header (required by WordPress)
├── index.php               ← Main page template (all sections)
├── header.php              ← HTML head + body open
├── footer.php              ← wp_footer + closing tags
├── functions.php           ← Theme setup, CPTs, Customizer, meta boxes
├── assets/
│   ├── css/
│   │   └── main.css        ← All styles (extracted from original HTML)
│   └── js/
│       └── main.js         ← All scripts (extracted + WP-integrated)
└── assets/images/          ← Upload placeholder/fallback images here
```

---

## 🚀 Installation

1. **Upload** the `munnar-galaxy-theme` folder to `/wp-content/themes/`
2. Go to **Appearance → Themes** and **Activate** "Munnar Galaxy Homestay"
3. Go to **Appearance → Customize** to configure images and settings

---

## 🖼 Adding Images

### Method 1 — WordPress Customizer (recommended for Hero, About, Activity pages)
Go to **Appearance → Customize** and find:
- **🏔 Hero Slider** → Upload 3–5 landscape images (1920×1080px recommended) for the homepage slider
- **🌿 About Section** → Upload main about image and small accent image
- **🥾 Activity Page** → Upload hero backgrounds for Activities and Explore pages

### Method 2 — Custom Post Types (for Rooms and Gallery)
- **Rooms** → Go to **Rooms → Add New**, fill in room details, set Featured Image
- **Gallery** → Go to **Gallery → Add Gallery Image**, set Featured Image, category, and order

### Method 3 — Image Manager Admin Page
Go to **🖼 Image Manager** in the WordPress admin menu for guided instructions.

---

## ✉️ Email Setup (EmailJS)

1. Create a free account at https://www.emailjs.com
2. Add your email service (Gmail recommended)
3. Create a template with variables: `{{from_name}}`, `{{from_email}}`, `{{phone}}`, `{{checkin}}`, `{{checkout}}`, `{{room}}`, `{{message}}`
4. Go to **Appearance → Customize → ✉️ EmailJS Settings** and enter your:
   - Public Key
   - Service ID
   - Template ID

---

## 📞 Contact Details

Update all contact info in **Appearance → Customize → 📞 Contact & Social**:
- Phone, Email, Address
- WhatsApp link
- Social media URLs (Instagram, Facebook, YouTube)
- Google Maps embed URL

---

## 🛏 Room Management

Rooms are managed via the **Rooms** custom post type:
1. Go to **Rooms → Add New**
2. Set the room **title** (e.g. "Tea Mist Suite")
3. Set the **Featured Image** (room photo — 700×500px recommended)
4. Fill in **Room Details** meta box:
   - Room Type, Price per Night, Amenities, Max Guests, Room Size
   - Additional image URLs (one per line)
5. Publish

---

## 🖼 Gallery Management

1. Go to **Gallery → Add Gallery Image**
2. Set **title** and **Featured Image**
3. Choose **Category**: Rooms / Nature / Food / Activities / Property
4. Set **Display Order** (lower = shown first)
5. Publish

---

## 📝 Blog Posts (Travel Journal)

Use the standard WordPress **Posts** feature. Set a Featured Image on each post to display as the blog card thumbnail.

---

## 🎨 Image Size Recommendations

| Location          | Recommended Size  |
|-------------------|-------------------|
| Hero Slider       | 1920 × 1080 px    |
| Room Photos       | 700 × 500 px      |
| Gallery Images    | 800 × 600 px      |
| About Main Image  | 700 × 480 px      |
| About Accent      | 200 × 200 px      |
| Blog Thumbnails   | 800 × 500 px      |
| Activity Heroes   | 1200 × 440 px     |

---

## ⚙️ WordPress Requirements

- WordPress 6.0+
- PHP 7.4+
- The theme uses EmailJS for contact forms (no server-side PHP email configuration needed)
- Works with any standard WordPress hosting (Hostinger, SiteGround, Bluehost, etc.)
