# Feedingback WordPress Theme — Preview

## Theme overview

**Feedingback** is a custom WordPress portfolio theme (v1.0.0) for artists and musicians by **Kusum Normoyle**. It uses a light, minimal layout with a white background and black text.

---

## Image preview (screenshot)

A static **HTML preview** is included so you can see the theme layout without WordPress:

- **File:** `preview.html` (in this folder)
- **How to get an image:** Open `preview.html` in your browser (double‑click or drag into Chrome/Safari/Firefox), then take a screenshot:
  - **Mac:** `Cmd + Shift + 4` (region) or `Cmd + Shift + 5` (window/screen options)
  - **Windows:** `Win + Shift + S` or use Snipping Tool
- Save the screenshot as `theme-preview.png` (or any name) to use as theme thumbnail or in docs.

The preview shows: header with “Feedingback” and Type/Year filters, 4‑column portfolio grid with placeholder cards, and black footer with accordion links and mailing list.

---

## Live preview (WordPress)

1. **Start WordPress** (if you use a local server):
   ```bash
   ./start-server.sh
   ```
   Or use your usual method (e.g. MAMP, Local, Docker).

2. **Install & activate the theme**
   - Upload the `theme-export-2` folder to `wp-content/themes/` (or zip and use **Appearance → Themes → Add New → Upload Theme**).
   - Rename the folder to `feedingback` if you want the slug to match the theme name.
   - Go to **Appearance → Themes**, find **Feedingback**, and click **Activate**.

3. **Basic setup**
   - **Settings → Reading**: set “Your homepage displays” to **A static page** and choose your homepage (or leave “Latest posts”).
   - Create **Portfolio** posts with featured images, years, categories, and gallery items.
   - Use **Appearance → Footer Content** to edit footer sections.

4. **Open the site** in your browser (e.g. `http://localhost:8000` or your dev URL).

---

## Design

### Colors
- **Background**: `#FFFFFF`
- **Text**: `#000000`
- **Accent**: `#00E5AA` (mint green — buttons, hover)
- **Grey**: `#999999`

### Typography
- **Font**: Inter (Google Fonts)
- **Icons**: Teeny Icons (CDN)

### Layout
- **Max width**: 1370px (container), 1216px (header)
- **Padding**: 77px horizontal on desktop
- **Responsive**: 4-column grid on desktop; adapts for tablet and mobile

---

## Main areas

### Homepage
- **Header**: Fixed; logo/site title (or custom logo from Customizer); **Type** and **Year** filter dropdowns.
- **Portfolio grid**: Responsive grid of project cards (image, title, year, category tags). Clicking a card or tag goes to the project or filters the grid.
- **Footer**: Dark section with editable accordion blocks (e.g. Biography, Links), mailing list form, and links (Press, Download, Instagram, SoundCloud, Contact).

### Single portfolio (project) page
- **Header**: Same logo; project nav **← × →** (previous / close / next). Close goes to homepage.
- **Content**: Large project title and year; category tags with bullet separators; full-width featured image/video/embed; gallery with lightbox (images, video, embeds).
- **Footer**: Same as homepage (biography, mailing list, links).

### Custom page templates
- **Biography** (`page-biography.php`): Biography content; accordion default (open/closed) set in Customizer.
- **Contact** (`page-contact.php`): Contact form; email and behavior configurable via theme/Customizer.
- **Press** (`page-press.php`): Press/publications content.

### Archives
- **Portfolio category** (`taxonomy-portfolio_category.php`): Archive by Type.
- **Portfolio tag** (`taxonomy-portfolio_tag.php`): Archive by tag.

---

## Features

| Feature | Description |
|--------|-------------|
| **Portfolio CPT** | Custom post type “Portfolio” with categories and tags |
| **Filters** | Homepage Type & Year dropdowns; category tags on cards filter the grid |
| **Gallery** | Per-project gallery (Media Library); lightbox for images, video, embeds |
| **Footer manager** | **Appearance → Footer Content** to edit sections and labels |
| **Customizer** | Site logo, portfolio order (date/title/menu), biography accordion default, contact email |
| **Password protection** | Standard WordPress password protection on pages (including Biography, Contact, Press) |
| **Keyboard nav** | On project pages: ← previous, → next, × (or Esc) back to homepage |
| **Responsive** | Breakpoints around 640px, 768px, 1024px, 1440px |

---

## File structure (high level)

```
theme-export-2/
├── style.css              # Main styles + theme header
├── functions.php          # Theme setup, CPT, Customizer, meta
├── header.php             # Header, logo, filters or project nav
├── footer.php             # Footer, accordion, mailing list
├── index.php              # Homepage (portfolio grid)
├── single.php             # Default single post
├── single-portfolio.php   # Single project template
├── archive.php            # Archive
├── page.php               # Default page (with password support)
├── page-biography.php     # Biography template
├── page-contact.php       # Contact template
├── page-press.php         # Press template
├── header-filters.php     # Type & Year dropdowns
├── template-parts/
│   └── portfolio-grid.php # Grid markup and loop
├── taxonomy-portfolio_category.php
├── taxonomy-portfolio_tag.php
├── admin-footer-content.php  # Footer content admin UI
└── js/
    ├── main.js            # Global behavior
    ├── filters.js         # Homepage filtering
    └── lightbox.js        # Gallery lightbox
```

---

## Customization tips

1. **Logo**: **Appearance → Customize** → upload site logo (replaces text site title when set).
2. **Portfolio order**: Customizer option for date (newest/oldest), title (A–Z / Z–A), or menu order.
3. **Footer**: **Appearance → Footer Content** to add/edit sections and titles.
4. **Contact form**: Set recipient email (and any other options) in Customizer/theme options.
5. **Mailing list**: Form is in the theme; connect to your list provider via plugin or custom code.

---

## Requirements

- WordPress 5.0+
- PHP 7.4+
- Post thumbnails (featured images) support

---

## Package info

- **Theme name:** Feedingback  
- **Version:** 1.0.0  
- **Author:** Kusum Normoyle  
- **Website:** https://feedingback.xyz  
- **Package:** theme-export-2 (December 2024)  
- **Docs:** README.md, CHANGELOG.md, PACKAGE-INFO.txt  

Optional: add `screenshot.png` (e.g. 1200×900px) in the theme folder for the thumbnail in **Appearance → Themes**.
