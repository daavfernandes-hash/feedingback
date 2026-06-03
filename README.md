# Feedingback WordPress Theme

A custom WordPress portfolio theme designed for artists and musicians.

## Theme Information

- **Theme Name:** Feedingback
- **Version:** 1.0.0
- **Author:** Kusum Normoyle
- **Website:** https://feedingback.xyz
- **License:** GNU General Public License v2 or later

## Installation

1. **Upload the theme:**
   - Upload the entire `theme-export-2` folder to `/wp-content/themes/` on your WordPress site
   - Rename the folder to `feedingback` (optional but recommended)
   - Or upload via WordPress admin: Appearance → Themes → Add New → Upload Theme

2. **Activate the theme:**
   - Go to Appearance → Themes
   - Find "Feedingback"
   - Click Activate

3. **Add a theme screenshot (optional):**
   - Add a `screenshot.png` file (1200x900px recommended) to the theme folder
   - This will display as the theme thumbnail in Appearance → Themes

## Local preview (demo content)

See **[LOCAL-PREVIEW.md](LOCAL-PREVIEW.md)** for running WordPress in Docker with seeded portfolio posts, or opening the static `preview.html` mock.

## Features

### Homepage
- Clean, minimal design with white background
- Logo/site title in header
- Filter dropdowns (Type & Year) for portfolio projects
- Responsive 4-column projects grid (adjusts for tablet/mobile)
- Portfolio project cards with images, titles, years, and categories
- Clickable category tags that filter the homepage
- Black footer section with accordion sections
- Mailing list subscription form
- Footer links (Upcoming and press, Download, Instagram, SoundCloud, Contact)

### Project Pages
- Navigation icons (← × →) on same line as title
- Large project title and year
- Category tags with bullet separators
- Full-width featured image/video/embed
- Gallery section with lightbox support
- Responsive design for all screen sizes

### Custom Post Types
- **Portfolio:** Custom post type for projects
- **Portfolio Categories:** Taxonomy for project types
- **Portfolio Tags:** Taxonomy for additional categorization

### Custom Page Templates
- **Biography Page:** Template for biography content
- **Contact Page:** Template for contact form
- **Upcoming and press page:** Basic content page template

### Theme Customizer Options
- Site logo upload
- Portfolio post order settings
- Footer content manager (Appearance → Footer Content)
- Biography accordion default state (open/closed)
- Contact form email settings

## Configuration

### Setting Up Portfolio Projects

1. **Create Portfolio Projects:**
   - Go to Portfolio → Add New
   - Add title, featured image, and content
   - Set project year in "Project Details" meta box
   - Select or create portfolio categories (Type)
   - Add portfolio tags if needed
   - Add gallery items in "Project Gallery" meta box

2. **Configure Footer:**
   - Go to Appearance → Footer Content
   - Add/edit footer sections (Biography, Links, etc.)
   - Set Biography accordion to open/closed by default in Customizer

3. **Set Homepage:**
   - Go to Settings → Reading
   - Set "Your homepage displays" to "A static page"
   - Select your homepage (or create one using the default template)

## Customization

### Colors
The theme uses a clean black and white color scheme:
- Background: `#FFFFFF` (white)
- Text: `#000000` (black)
- Accent: `#00E5AA` (mint green for buttons)
- Grey text: `#999999`

### Typography
- Primary font: Inter (loaded from Google Fonts)
- Teeny Icons for iconography (loaded from CDN)

### Responsive Breakpoints
- Desktop: 1440px+
- Tablet: 1024px - 1440px
- Mobile/Tablet: 768px - 1024px
- Small Mobile: 640px and below

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Theme supports post thumbnails (featured images)

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- Responsive design for mobile, tablet, and desktop
- Keyboard navigation support on project pages

## File Structure

```
theme-export-2/
├── style.css (Main stylesheet with theme header)
├── functions.php (Theme functions and setup)
├── header.php (Header template)
├── footer.php (Footer template)
├── index.php (Homepage template)
├── single.php (Default single post template)
├── single-portfolio.php (Portfolio project template)
├── archive.php (Archive template)
├── page-biography.php (Biography page template)
├── page-contact.php (Contact page template)
├── page-press.php (Press page template)
├── header-filters.php (Filter dropdowns template)
├── admin-footer-content.php (Footer content manager)
├── taxonomy-portfolio_category.php (Category archive)
├── taxonomy-portfolio_tag.php (Tag archive)
├── template-parts/
│   └── portfolio-grid.php (Portfolio grid template)
└── js/
    ├── main.js (Main JavaScript)
    ├── filters.js (Filter functionality)
    └── lightbox.js (Gallery lightbox)
```

## Support

For theme support and updates, visit: https://feedingback.xyz

## License

GNU General Public License v2 or later
