# About Us Page - Complete Guide

## Overview
The About Us page is a comprehensive, dynamic page with left sidebar navigation and right content area. It provides detailed information about GPCET across 12 different sections.

## Page Structure

### Main Components
1. **Top Header** - NAAC/NBA logos, contact info, social media links
2. **Main Header** - College logo, name, and navigation menu
3. **Page Header** - Gradient banner with title and subtitle
4. **Sidebar Navigation** - 12 section links with icons
5. **Content Area** - Dynamic content that changes based on selected section
6. **Footer** - College information and quick links

## Sections Available

### 1. Overview (`overview.php`)
- College introduction and statistics
- Key highlights with icons
- Academic excellence features
- Why choose GPCET

**Features:**
- 4 animated statistics cards (Year, Departments, Students, NAAC Grade)
- Feature cards with icons
- Highlight boxes with success styling

### 2. History (`history.php`)
- Foundation story
- Timeline of major milestones (2007-2024)
- Achievements and recognition
- Legacy of excellence

**Features:**
- Interactive timeline with 8 major events
- Milestone cards
- Awards and recognition list

### 3. Vision & Mission (`vision-mission.php`)
- Vision statement
- Mission points
- Core values (6 cards)
- Strategic goals
- Quality policy

**Features:**
- Color-coded highlight boxes
- 6 core value cards with icons
- Strategic goals list

### 4. Management (`management.php`)
- Governing body information
- Management team cards
- Management philosophy

**Features:**
- Team cards with placeholder images
- Management philosophy highlights

### 5. Principal's Desk (`principal.php`)
- Principal's profile
- Message from principal
- Academic leadership features

**Features:**
- Principal profile card
- Quoted message box
- Leadership feature cards

### 6. Accreditation (`accreditation.php`)
- NAAC accreditation details
- NBA accreditation information
- AICTE approval
- Autonomous status

### 7. Infrastructure (`infrastructure.php`)
- Campus facilities
- Building information
- Infrastructure highlights

### 8. Facilities (`facilities.php`)
- Student amenities
- Library facilities
- Sports and recreation
- Hostel facilities

### 9. Achievements (`achievements.php`)
- Institutional achievements
- Student achievements
- Awards and recognition
- Success stories

### 10. Placements (`placements.php`)
- Placement statistics
- Top recruiters
- Training programs
- Career development

### 11. Campus Life (`campus-life.php`)
- Student clubs and societies
- Cultural activities
- Technical events
- Sports activities

### 12. Contact Us (`contact.php`)
- Contact information (address, phone, email)
- Department contacts
- Office hours
- Location map
- Social media links

**Features:**
- 4 contact cards with icons
- Department email list
- Embedded Google Maps
- Social media cards

## File Structure

```
pages/
├── about-us.php                    # Main page file
├── about-sections/                 # Section content files
│   ├── overview.php
│   ├── history.php
│   ├── vision-mission.php
│   ├── management.php
│   ├── principal.php
│   ├── accreditation.php
│   ├── infrastructure.php
│   ├── facilities.php
│   ├── achievements.php
│   ├── placements.php
│   ├── campus-life.php
│   └── contact.php
styles/
└── about-us.css                    # Page-specific styles
js/
└── about-us.js                     # Page-specific JavaScript
```

## How It Works

### Navigation System
1. **URL Parameters**: Sections are loaded via `?section=section-name`
2. **Active State**: Current section is highlighted in sidebar
3. **PHP Include**: Content is dynamically included from section files
4. **JavaScript**: Handles smooth transitions and mobile menu

### URL Examples
- `about-us.php` - Loads overview (default)
- `about-us.php?section=history` - Loads history section
- `about-us.php?section=contact` - Loads contact section

## Customization Guide

### Adding New Sections

1. **Create Section File**
```php
// pages/about-sections/new-section.php
<div class="content-section">
    <h2>Section Title</h2>
    <p>Your content here...</p>
</div>
```

2. **Add to Navigation** (in `about-us.php`)
```php
<li>
    <a href="?section=new-section" 
       class="<?php echo $section == 'new-section' ? 'active' : ''; ?>"
       data-section="new-section">
        <i class="fas fa-icon-name"></i> Section Name
    </a>
</li>
```

### Updating Content

#### Text Content
Edit the respective section file in `pages/about-sections/`

#### Statistics
Update numbers in `overview.php`:
```php
<div class="stat-box">
    <h3>2000+</h3>
    <p>Students</p>
</div>
```

#### Timeline Events
Add/edit events in `history.php`:
```php
<div class="timeline-item">
    <div class="timeline-year">2024</div>
    <div class="timeline-content">
        <h4>Event Title</h4>
        <p>Event description...</p>
    </div>
</div>
```

#### Team Members
Update in `management.php`:
```php
<div class="team-card">
    <div class="team-image">
        <i class="fas fa-user-tie"></i>
        <!-- Or use: <img src="path/to/image.jpg" alt="Name"> -->
    </div>
    <div class="team-info">
        <h4>Name</h4>
        <p class="position">Position</p>
        <p class="qualification">Qualification</p>
    </div>
</div>
```

#### Contact Information
Update in `contact.php`:
```php
<p>Phone: +91-XXXX-XXXXXX</p>
<p>Email: <a href="mailto:email@gpcet.ac.in">email@gpcet.ac.in</a></p>
```

#### Google Maps
Update map embed URL in `contact.php`:
```html
<iframe src="YOUR_GOOGLE_MAPS_EMBED_URL"></iframe>
```

### Styling Customization

#### Colors
Edit `styles/about-us.css`:
```css
/* Primary gradient */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

/* Change to your colors */
background: linear-gradient(135deg, #YOUR_COLOR1 0%, #YOUR_COLOR2 100%);
```

#### Card Styles
```css
.feature-card {
    border-top: 4px solid #667eea; /* Change color */
}
```

#### Statistics Colors
```css
.stat-box:nth-child(2) {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}
```

## CSS Classes Reference

### Layout Classes
- `.about-page` - Main page container
- `.page-header` - Top banner section
- `.about-content-wrapper` - Grid container for sidebar and content
- `.about-sidebar` - Left navigation sidebar
- `.about-main-content` - Right content area
- `.content-section` - Content wrapper

### Component Classes
- `.stats-grid` - Statistics cards container
- `.stat-box` - Individual statistic card
- `.team-grid` - Team members grid
- `.team-card` - Individual team member card
- `.features-grid` - Features/facilities grid
- `.feature-card` - Individual feature card
- `.timeline` - Timeline container
- `.timeline-item` - Timeline event
- `.contact-grid` - Contact cards grid
- `.contact-card` - Individual contact card

### Utility Classes
- `.highlight-box` - Highlighted content box
- `.highlight-box.success` - Green highlight
- `.highlight-box.info` - Blue highlight
- `.highlight-box.warning` - Orange highlight

## JavaScript Features

### Implemented Features
1. **Smooth Scrolling** - For anchor links
2. **Mobile Menu Toggle** - Collapsible navigation on mobile
3. **Loading Animation** - Fade-in effect for content
4. **Active State Management** - Highlights current section
5. **Statistics Animation** - Counting animation for numbers
6. **Back to Top Button** - Appears on scroll
7. **Print Functionality** - Print button for content
8. **Lazy Loading** - For images with data-src attribute

### Mobile Responsiveness

#### Breakpoints
- **968px and below**: Sidebar becomes horizontal grid
- **768px and below**: Single column layout, reduced font sizes
- **480px and below**: Further optimizations for small screens

#### Mobile Menu
- Automatically creates toggle button on mobile
- Collapsible navigation
- Touch-friendly interface

## Integration with Main Website

### Navigation Links
The page includes links to:
- Home page (`../index.html`)
- Department pages (`department-dynamic.php?dept=xxx`)
- News & Events (`news-events.html`)

### Header Consistency
Uses same header structure as other pages:
- Top header with accreditation logos
- Main header with college logo and navigation
- Consistent styling across all pages

## Best Practices

### Content Updates
1. Keep content concise and relevant
2. Update statistics regularly
3. Add real images instead of placeholders
4. Verify all contact information
5. Update timeline with new milestones

### Performance
1. Optimize images before uploading
2. Use lazy loading for images
3. Minimize custom CSS/JS when possible
4. Test on multiple devices

### SEO
1. Use descriptive section titles
2. Include relevant keywords naturally
3. Add meta descriptions (in main file)
4. Use proper heading hierarchy (h2, h3, h4)

### Accessibility
1. Use semantic HTML
2. Include alt text for images
3. Ensure sufficient color contrast
4. Test with keyboard navigation
5. Add ARIA labels where needed

## Testing Checklist

- [ ] All 12 sections load correctly
- [ ] Navigation highlights active section
- [ ] Mobile menu works properly
- [ ] Statistics animation works
- [ ] Back to top button appears
- [ ] All links work correctly
- [ ] Images load properly
- [ ] Contact form (if added) submits
- [ ] Google Maps displays correctly
- [ ] Print functionality works
- [ ] Responsive on all devices
- [ ] No console errors

## Troubleshooting

### Section Not Loading
- Check file exists in `pages/about-sections/`
- Verify filename matches URL parameter
- Check for PHP syntax errors

### Styling Issues
- Clear browser cache
- Check CSS file is linked correctly
- Verify class names match

### JavaScript Not Working
- Check browser console for errors
- Verify JS file is linked correctly
- Ensure jQuery/FontAwesome are loaded

### Mobile Menu Not Showing
- Check screen width is below 968px
- Verify JavaScript is enabled
- Check for console errors

## Future Enhancements

### Possible Additions
1. **Photo Gallery** - Add image galleries for each section
2. **Video Integration** - Embed promotional videos
3. **Testimonials** - Add student/alumni testimonials
4. **Virtual Tour** - 360° campus tour
5. **Download Section** - Brochures, prospectus PDFs
6. **FAQ Section** - Common questions and answers
7. **News Feed** - Latest news from database
8. **Events Calendar** - Upcoming events integration
9. **Search Functionality** - Search within about content
10. **Multi-language Support** - Regional language options

## Support

For issues or questions:
- Check this documentation first
- Review browser console for errors
- Test in different browsers
- Verify all files are uploaded correctly
- Check file permissions on server

## Version History

- **v1.0** (Current) - Initial release with 12 sections
  - Complete sidebar navigation
  - All section content files
  - Responsive design
  - JavaScript enhancements
  - Print functionality
  - Mobile menu

---

**Last Updated**: February 2026
**Status**: Complete and Ready for Production
