# TechEng College Website

A modern, responsive website for an engineering college built with HTML, CSS, and JavaScript.

## Features

- **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- **Dynamic Content**: JavaScript-powered dynamic loading of departments and news
- **Modern UI**: Clean, professional design with smooth animations
- **Interactive Elements**: Contact forms, navigation, and user interactions
- **Performance Optimized**: Fast loading with optimized images and code

## Structure

```
├── index.html              # Main homepage
├── styles/
│   └── main.css           # Main stylesheet with responsive design
├── js/
│   └── main.js            # JavaScript for interactivity and dynamic content
├── pages/
│   └── about.html         # About page (additional pages can be added)
├── data/
│   ├── departments.json   # Department information
│   └── news.json         # News and events data
└── README.md             # This file
```

## Pages Included

1. **Homepage** (`index.html`)
   - Hero section with animated statistics
   - About section with key features
   - Dynamic departments showcase
   - Latest news and events
   - Admissions information
   - Contact form

2. **About Page** (`pages/about.html`)
   - Detailed college history
   - Mission and vision
   - Core values
   - Leadership team
   - Achievements and accreditations

## Key Features

### Dynamic Content
- Departments are loaded from `data/departments.json`
- News and events from `data/news.json`
- Animated counters for statistics
- Interactive contact form

### Responsive Design
- Mobile-first approach
- Hamburger menu for mobile devices
- Flexible grid layouts
- Optimized images with lazy loading

### Modern JavaScript Features
- Smooth scrolling navigation
- Intersection Observer for animations
- Form validation and handling
- Search functionality (extensible)
- Debounced functions for performance

## Getting Started

1. **Clone or download** the project files
2. **Open `index.html`** in a web browser
3. **For development**: Use a local server (like Live Server in VS Code)

## Customization

### Adding New Departments
Edit `data/departments.json` to add or modify department information:

```json
{
  "id": "new-dept",
  "name": "New Department",
  "description": "Department description",
  "head": "Dr. Name",
  "faculty": 30,
  "students": 400,
  "programs": ["B.Tech", "M.Tech"],
  "specializations": ["Area 1", "Area 2"],
  "facilities": ["Lab 1", "Lab 2"],
  "achievements": ["Achievement 1", "Achievement 2"]
}
```

### Adding News/Events
Edit `data/news.json` to add new news items or events:

```json
{
  "id": 7,
  "title": "New Event",
  "content": "Event description",
  "date": "2024-02-01",
  "category": "Category",
  "image": "image-url",
  "author": "Author Name"
}
```

### Styling
- Main styles in `styles/main.css`
- CSS variables for easy color scheme changes
- Modular CSS structure for easy maintenance

### JavaScript Functionality
- Core functionality in `js/main.js`
- Modular functions for easy extension
- Event listeners for user interactions

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Performance Features

- Lazy loading for images
- Optimized CSS and JavaScript
- Minimal external dependencies
- Efficient DOM manipulation

## Future Enhancements

Potential additions for expanded functionality:
- Student portal integration
- Online admission system
- Faculty profiles
- Research publications
- Alumni network
- Event calendar
- Photo gallery
- Virtual campus tour

## Technologies Used

- **HTML5**: Semantic markup
- **CSS3**: Modern styling with Flexbox and Grid
- **JavaScript (ES6+)**: Interactive functionality
- **Font Awesome**: Icons
- **Google Fonts**: Typography
- **Unsplash**: Placeholder images

## License

This project is open source and available under the MIT License.