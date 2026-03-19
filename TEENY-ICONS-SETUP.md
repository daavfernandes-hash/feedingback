# Teeny Icons Integration

The theme now uses [Teeny Icons](https://www.freeicons.org/icons/teeny-icons) for all iconography.

## Current Setup

Icons are loaded via CDN in `functions.php`. The following icons are used:

- **Navigation**: `ti-arrow-left`, `ti-arrow-right`, `ti-x` (close)
- **Filters**: `ti-chevron-down` (dropdown arrows)
- **Footer**: `ti-chevron-down` (accordion), `ti-download` (download links), `ti-arrow-top-right` (external links)

## Alternative: Local Installation

If you prefer to host the icons locally (better performance, no external dependency):

1. Download Teeny Icons from:
   - GitHub: https://github.com/teenyicons/teenyicons
   - Or: https://www.freeicons.org/icons/teeny-icons

2. Extract the files and place the CSS file in your theme:
   ```
   theme-export-2/assets/teenyicons/teenyicons.css
   ```

3. Update `functions.php` to use the local file:
   ```php
   // Comment out the CDN line and uncomment:
   wp_enqueue_style('teeny-icons', get_template_directory_uri() . '/assets/teenyicons/teenyicons.css', array(), '1.0.0');
   ```

## Available Icons

Browse all 1200+ icons at: https://www.freeicons.org/icons/teeny-icons

To use an icon, add it to your template:
```html
<i class="ti ti-icon-name"></i>
```

## Customization

Icon colors and sizes can be customized in `style.css`:
- Footer icons: White (#FFFFFF)
- Navigation icons: Gray (#999999) with black hover
- Filter icons: White (#FFFFFF)

All icons inherit the `color` CSS property, so you can easily change colors throughout the theme.


