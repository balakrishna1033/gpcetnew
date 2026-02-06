# About Us Page - Quick Reference Card

## 🚀 Quick Access

**Main URL**: `pages/about-us.php`

## 📂 File Structure

```
pages/
├── about-us.php                    # Main page
└── about-sections/                 # 12 section files
    ├── overview.php
    ├── history.php
    ├── vision-mission.php
    ├── management.php
    ├── principal.php
    ├── accreditation.php
    ├── infrastructure.php
    ├── facilities.php
    ├── achievements.php
    ├── placements.php
    ├── campus-life.php
    └── contact.php

styles/
└── about-us.css                    # Page styles

js/
└── about-us.js                     # Page scripts
```

## 🔗 Section URLs

| Section | URL |
|---------|-----|
| Overview | `about-us.php` or `about-us.php?section=overview` |
| History | `about-us.php?section=history` |
| Vision & Mission | `about-us.php?section=vision-mission` |
| Management | `about-us.php?section=management` |
| Principal's Desk | `about-us.php?section=principal` |
| Accreditation | `about-us.php?section=accreditation` |
| Infrastructure | `about-us.php?section=infrastructure` |
| Facilities | `about-us.php?section=facilities` |
| Achievements | `about-us.php?section=achievements` |
| Placements | `about-us.php?section=placements` |
| Campus Life | `about-us.php?section=campus-life` |
| Contact Us | `about-us.php?section=contact` |

## ⚡ Quick Edits

### Update Statistics (overview.php)
```php
<div class="stat-box">
    <h3>2007</h3>        <!-- Change year -->
    <p>Year Established</p>
</div>
```

### Update Contact Info (contact.php)
```php
<p>Phone: +91-8555-277733</p>        <!-- Change phone -->
<p>Email: info@gpcet.ac.in</p>       <!-- Change email -->
```

### Update Team Member (management.php)
```php
<div class="team-card">
    <div class="team-image">
        <i class="fas fa-user-tie"></i>  <!-- Or use <img> -->
    </div>
    <div class="team-info">
        <h4>Name</h4>                    <!-- Change name -->
        <p class="position">Position</p> <!-- Change position -->
    </div>
</div>
```

### Change Colors (about-us.css)
```css
/* Primary gradient */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
/* Change to your colors */
```

## 🎨 Key CSS Classes

| Class | Purpose |
|-------|---------|
| `.about-page` | Main container |
| `.about-sidebar` | Left navigation |
| `.about-main-content` | Right content area |
| `.stats-grid` | Statistics cards |
| `.team-grid` | Team member cards |
| `.features-grid` | Feature cards |
| `.timeline` | Timeline container |
| `.highlight-box` | Highlighted content |
| `.contact-grid` | Contact cards |

## 📱 Responsive Breakpoints

- **Desktop**: 969px+ (sidebar + content)
- **Tablet**: 768px - 968px
- **Mobile**: < 768px (stacked)

## ✨ Features

- ✅ 12 sections with sidebar navigation
- ✅ Animated statistics
- ✅ Timeline for history
- ✅ Team cards
- ✅ Feature cards with icons
- ✅ Google Maps integration
- ✅ Mobile responsive
- ✅ Back to top button
- ✅ Print functionality

## 🔧 Common Tasks

### Add New Section
1. Create `pages/about-sections/new-section.php`
2. Add link in `about-us.php` navigation
3. Add content with `.content-section` wrapper

### Update Google Maps
Edit `contact.php`:
```html
<iframe src="YOUR_GOOGLE_MAPS_EMBED_URL"></iframe>
```

### Add Team Photo
Replace icon with image:
```php
<div class="team-image">
    <img src="../uploads/photo.jpg" alt="Name">
</div>
```

## 📖 Full Documentation

- **Complete Guide**: ABOUT-US-PAGE-GUIDE.md
- **Implementation Summary**: ABOUT-US-IMPLEMENTATION-SUMMARY.md

## ✅ Status

**Complete**: All 12 sections implemented and tested
**Ready**: Production-ready, fully responsive
**Documented**: Comprehensive guides available

---

**Quick Help**: Check ABOUT-US-PAGE-GUIDE.md for detailed instructions
