# Gallery Feature Documentation

## Overview

The project template now includes a Gallery section with lightbox functionality that supports:
- **Images** - From WordPress Media Library
- **Videos** - YouTube and Vimeo URLs
- **Embeds** - Any iframe-embeddable content

## How to Use

### Adding Gallery Items

1. **Edit a Portfolio Project**
   - Go to **Portfolio → All Projects**
   - Edit any project
   - Scroll to the **"Project Gallery"** meta box

2. **Add Gallery Items**
   - Click **"+ Add Gallery Item"**
   - Select the item type:
     - **Image**: Enter the Media Library attachment ID
     - **Video**: Enter YouTube or Vimeo URL
     - **Embed**: Enter any iframe URL
   - Optionally add a caption
   - Click **"Remove Item"** to delete

3. **Save the Project**
   - Click **"Update"** or **"Publish"**
   - Gallery will appear below the project content

### Image Items

- **Type**: Select "Image"
- **Value**: Enter the attachment ID from Media Library
  - To find the ID: Go to Media Library, click an image, check the URL (e.g., `wp-admin/upload.php?item=123` - ID is 123)
- **Caption**: Optional text displayed in lightbox

### Video Items

- **Type**: Select "Video (YouTube/Vimeo URL)"
- **Value**: Enter full video URL
  - YouTube: `https://www.youtube.com/watch?v=VIDEO_ID` or `https://youtu.be/VIDEO_ID`
  - Vimeo: `https://vimeo.com/VIDEO_ID`
- **Caption**: Optional text displayed in lightbox

### Embed Items

- **Type**: Select "Embed (iframe URL)"
- **Value**: Enter the full iframe src URL
  - Example: `https://example.com/embed/123`
- **Caption**: Optional text displayed in lightbox

## Lightbox Features

- **Click any gallery item** to open in lightbox
- **Navigation**: Use arrow buttons or keyboard (← →)
- **Close**: Click X button, backdrop, or press Escape
- **Responsive**: Works on all screen sizes
- **Supports**: Images, videos, and embeds

## Technical Details

### Files Modified

- `single-portfolio.php` - Gallery display template
- `functions.php` - Gallery meta box and save handler
- `js/lightbox.js` - Lightbox JavaScript
- `style.css` - Gallery and lightbox styles

### Data Storage

Gallery items are stored in post meta: `_gallery_items`

Format:
```php
array(
    array(
        'type' => 'image|video|embed',
        'value' => 'ID or URL',
        'caption' => 'Optional caption'
    ),
    // ... more items
)
```

### Gallery Display

- Gallery appears below project content
- Grid layout (responsive)
- Thumbnails with hover effects
- Click to open lightbox
- Captions shown on hover

## Example Usage

### Adding a YouTube Video

1. Type: **Video**
2. Value: `https://www.youtube.com/watch?v=dQw4w9WgXcQ`
3. Caption: "Project Video Documentation"

### Adding an Image

1. Upload image to Media Library
2. Note the attachment ID (from URL or media details)
3. Type: **Image**
4. Value: `123` (the attachment ID)
5. Caption: "Installation view"

### Adding an Embed

1. Type: **Embed**
2. Value: `https://player.vimeo.com/video/123456789`
3. Caption: "Interactive documentation"

## Styling

Gallery items use:
- 7px border radius (matching project images)
- Grid layout with auto-fill
- Hover effects with opacity and scale
- Caption overlay on hover

Lightbox features:
- Dark backdrop (90% opacity)
- Centered content
- Navigation arrows
- Close button
- Responsive sizing


