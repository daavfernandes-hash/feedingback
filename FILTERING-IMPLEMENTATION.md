# Front-End Filtering Implementation

## Overview

The theme now includes complete front-end filtering for portfolio projects using query parameters. Filters work via URL query strings (`?type=TERM_SLUG&year=YYYY`) and reload the page with filtered results.

## Key Code Snippets

### 1. WP_Query with tax_query / meta_query / year

**File:** `template-parts/portfolio-grid.php`

```php
// Initialize query arrays
$tax_query = array();
$meta_query = array();

// Add Type filter (portfolio_category taxonomy or _category meta)
if (!empty($filter_type)) {
    // First try taxonomy
    $type_term = get_term_by('slug', $filter_type, 'portfolio_category');
    if ($type_term) {
        // Use taxonomy query
        $tax_query[] = array(
            'taxonomy' => 'portfolio_category',
            'field'    => 'slug',
            'terms'    => $filter_type,
        );
    } else {
        // Fallback to meta field
        $meta_query[] = array(
            'key'     => '_category',
            'value'   => array($filter_type, $category_name),
            'compare' => 'IN',
        );
    }
}

// Add Year filter
if (!empty($filter_year)) {
    $meta_query[] = array(
        'key'     => '_year',
        'value'   => $filter_year,
        'compare' => '=',
    );
}

// Add queries to args if they exist
if (!empty($tax_query)) {
    $portfolio_args['tax_query'] = $tax_query;
}

if (!empty($meta_query)) {
    if (count($meta_query) > 1) {
        $meta_query['relation'] = 'AND';
    }
    $portfolio_args['meta_query'] = $meta_query;
}

$portfolio_query = new WP_Query($portfolio_args);
```

### 2. Markup for Dropdowns and Clear Button

**File:** `header-filters.php`

```php
<div class="header-filters">
    <div class="filter-dropdown">
        <label for="filter-type" class="filter-label">Type</label>
        <select id="filter-type" name="type" class="filter-select">
            <option value="">All Types</option>
            <?php foreach ($all_types as $slug => $name) : ?>
                <option value="<?php echo esc_attr($slug); ?>" <?php selected($current_type, $slug); ?>>
                    <?php echo esc_html($name); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="filter-dropdown">
        <label for="filter-year" class="filter-label">Year</label>
        <select id="filter-year" name="year" class="filter-select">
            <option value="">All Years</option>
            <?php foreach ($all_years as $year) : ?>
                <option value="<?php echo esc_attr($year); ?>" <?php selected($current_year, $year); ?>>
                    <?php echo esc_html($year); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <?php if ($has_filters) : ?>
        <button id="filter-clear" class="filter-button filter-clear-button">Clear</button>
    <?php endif; ?>
</div>
```

### 3. JavaScript for URL Updates

**File:** `js/filters.js`

```javascript
// Update URL with new filter values
function updateFilters() {
    const type = typeSelect.value;
    const year = yearSelect.value;
    
    const newParams = new URLSearchParams();
    
    if (type) {
        newParams.set('type', type);
    }
    if (year) {
        newParams.set('year', year);
    }
    
    // Build new URL
    const newUrl = newParams.toString() 
        ? window.location.pathname + '?' + newParams.toString()
        : window.location.pathname;
    
    // Reload page with new filters
    window.location.href = newUrl;
}

// Handle type dropdown change
typeSelect.addEventListener('change', function() {
    updateFilters();
});

// Handle year dropdown change
yearSelect.addEventListener('change', function() {
    updateFilters();
});

// Handle clear button click
if (clearButton) {
    clearButton.addEventListener('click', function(e) {
        e.preventDefault();
        // Navigate to homepage without query parameters
        window.location.href = window.location.pathname;
    });
}
```

### 4. Clickable Category Labels

**File:** `template-parts/portfolio-grid.php`

```php
<!-- Tags Container with Clickable Type Labels -->
<div class="project-tags">
    <?php
    // Display Type as clickable link
    if ($type_name) :
        $type_link = home_url('/');
        $type_params = array();
        if ($current_year) {
            $type_params['year'] = $current_year;
        }
        $type_params['type'] = $type_slug;
        $type_link = add_query_arg($type_params, $type_link);
        ?>
        <a href="<?php echo esc_url($type_link); ?>" class="project-tag project-tag-link" data-tag="<?php echo esc_attr($type_slug); ?>">
            <?php echo esc_html(strtoupper($type_name)); ?>
        </a>
    <?php endif; ?>
    
    <?php
    // Display other tags (non-clickable)
    if ($tags && !is_wp_error($tags)) {
        foreach ($tags as $tag) {
            echo '<span class="project-tag" data-tag="' . esc_attr(strtolower($tag->slug)) . '">' . esc_html(strtoupper($tag->name)) . '</span>';
        }
    }
    ?>
</div>
```

## How It Works

1. **Dropdown Population**: The `header-filters.php` template part queries all portfolio posts and collects unique types (from `portfolio_category` taxonomy or `_category` meta) and years (from `_year` meta or post date).

2. **Filter Selection**: When a user selects a filter, `filters.js` updates the URL with query parameters and reloads the page.

3. **Query Filtering**: The `portfolio-grid.php` template reads `$_GET['type']` and `$_GET['year']` and builds a `WP_Query` with appropriate `tax_query` and `meta_query` arguments.

4. **Clickable Labels**: Type labels under each project are rendered as links that preserve the current year filter (if any) and add the type filter.

5. **Clear Button**: The Clear button only appears when filters are active and removes all query parameters to show all projects.

## Features

✅ Dropdown filters populated dynamically from WordPress data
✅ Query parameter-based filtering (no AJAX required)
✅ Type filter uses taxonomy first, falls back to meta field
✅ Year filter uses `_year` meta field, falls back to post date
✅ Clickable category/type labels under each project
✅ Clear button shows/hides based on active filters
✅ Selected values persist after page reload
✅ Works out of the box - no plugins required

## Files Modified/Created

- ✅ `header.php` - Updated to use new filter template part
- ✅ `header-filters.php` - New template part for dropdown filters
- ✅ `template-parts/portfolio-grid.php` - Updated with query parameter filtering
- ✅ `js/filters.js` - New JavaScript file for dropdown handlers
- ✅ `functions.php` - Added filter script enqueue and meta field registration
- ✅ `style.css` - Added styles for select dropdowns and clickable tags

## Testing

After installation:
1. Create several portfolio projects with different types and years
2. Visit the homepage
3. Select a Type from the dropdown - page should reload showing only that type
4. Select a Year - should filter by both type and year
5. Click a type label under a project - should filter by that type
6. Click Clear - should show all projects again


