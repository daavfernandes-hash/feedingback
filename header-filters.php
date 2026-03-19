<?php
/**
 * Header Filters Template Part
 * Displays Type and Year dropdown filters for homepage
 *
 * @package Feedingback
 */

// Only show on homepage - strict check
if (!is_front_page() && !is_home() && !(is_page() && get_option('page_on_front') == get_the_ID())) {
    return;
}

// Additional check: don't show on single portfolio posts
if (is_single() && get_post_type() === 'portfolio') {
    return;
}

// Get all portfolio posts to collect unique values
$all_portfolio_args = array(
    'post_type' => 'portfolio',
    'posts_per_page' => -1,
    'post_status' => 'publish',
);

$all_portfolio_query = new WP_Query($all_portfolio_args);

// Collect unique categories/types and years
$all_types = array();
$all_years = array();

if ($all_portfolio_query->have_posts()) {
    while ($all_portfolio_query->have_posts()) {
        $all_portfolio_query->the_post();
        
        // Get Type from portfolio_category taxonomy first, fallback to _category meta
        $type_terms = get_the_terms(get_the_ID(), 'portfolio_category');
        if ($type_terms && !is_wp_error($type_terms)) {
            foreach ($type_terms as $term) {
                if (!in_array($term->slug, $all_types)) {
                    $all_types[$term->slug] = $term->name;
                }
            }
        } else {
            // Fallback to meta field
            $category = get_post_meta(get_the_ID(), '_category', true);
            if ($category && !in_array($category, $all_types)) {
                $all_types[sanitize_title($category)] = $category;
            }
        }
        
        // Get Year from meta field, fallback to post date
        $year = get_post_meta(get_the_ID(), '_year', true);
        if (!$year) {
            $year = get_the_date('Y');
        }
        if ($year && !in_array($year, $all_years)) {
            $all_years[] = $year;
        }
    }
    wp_reset_postdata();
}

// Sort years descending
rsort($all_years);

// Get current filter values from URL (support arrays)
$current_types = array();
$current_years = array();

if (isset($_GET['type'])) {
    if (is_array($_GET['type'])) {
        $current_types = array_map('sanitize_text_field', $_GET['type']);
    } else {
        $current_types = array(sanitize_text_field($_GET['type']));
    }
}

if (isset($_GET['year'])) {
    if (is_array($_GET['year'])) {
        $current_years = array_map('sanitize_text_field', $_GET['year']);
    } else {
        $current_years = array(sanitize_text_field($_GET['year']));
    }
}

$has_filters = !empty($current_types) || !empty($current_years);
?>

<div class="header-filters">
    <div class="filter-dropdown">
        <button type="button" class="filter-toggle-button" data-filter="type" id="filter-type-toggle">
            <span class="filter-toggle-text">Type</span>
            <span class="filter-arrow-icon filter-arrow-down">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.49992 10.2072L11.707 6.00006L3.29282 6.00006L7.49992 10.2072Z" fill="#FFFFFF"/>
                </svg>
            </span>
            <span class="filter-arrow-icon filter-arrow-up" style="display: none;">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.50008 4.79285L3.29297 8.99995H11.7072L7.50008 4.79285Z" fill="#FFFFFF"/>
                </svg>
            </span>
        </button>
        <div class="filter-select-wrapper" id="filter-type-wrapper">
            <div class="filter-options-list" id="filter-type-list">
                <?php foreach ($all_types as $slug => $name) : ?>
                    <label class="filter-option-item">
                        <input type="checkbox" 
                               class="filter-option-checkbox" 
                               name="type[]" 
                               value="<?php echo esc_attr($slug); ?>" 
                               <?php checked(in_array($slug, $current_types), true); ?>>
                        <span class="filter-option-text"><?php echo esc_html($name); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <div class="filter-dropdown">
        <button type="button" class="filter-toggle-button" data-filter="year" id="filter-year-toggle">
            <span class="filter-toggle-text">Year</span>
            <span class="filter-arrow-icon filter-arrow-down">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.49992 10.2072L11.707 6.00006L3.29282 6.00006L7.49992 10.2072Z" fill="#FFFFFF"/>
                </svg>
            </span>
            <span class="filter-arrow-icon filter-arrow-up" style="display: none;">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.50008 4.79285L3.29297 8.99995H11.7072L7.50008 4.79285Z" fill="#FFFFFF"/>
                </svg>
            </span>
        </button>
        <div class="filter-select-wrapper" id="filter-year-wrapper">
            <div class="filter-options-list" id="filter-year-list">
                <?php foreach ($all_years as $year) : ?>
                    <label class="filter-option-item">
                        <input type="checkbox" 
                               class="filter-option-checkbox" 
                               name="year[]" 
                               value="<?php echo esc_attr($year); ?>" 
                               <?php checked(in_array($year, $current_years), true); ?>>
                        <span class="filter-option-text"><?php echo esc_html($year); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <?php if ($has_filters) : ?>
        <button id="filter-clear" class="filter-button filter-clear-button">Clear</button>
    <?php endif; ?>
</div>

