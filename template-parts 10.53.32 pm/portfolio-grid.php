<?php
/**
 * Template part for displaying the portfolio grid with filters
 *
 * @package Feedingback
 */

// Get filter values from query parameters (support arrays)
$filter_types = array();
$filter_years = array();

if (isset($_GET['type'])) {
    if (is_array($_GET['type'])) {
        $filter_types = array_map('sanitize_text_field', $_GET['type']);
    } else {
        $filter_types = array(sanitize_text_field($_GET['type']));
    }
}

if (isset($_GET['year'])) {
    if (is_array($_GET['year'])) {
        $filter_years = array_map('sanitize_text_field', $_GET['year']);
    } else {
        $filter_years = array(sanitize_text_field($_GET['year']));
    }
}

// Get the portfolio order setting from customizer
$portfolio_order = get_theme_mod('portfolio_order', 'date_desc');

// Set up query args
$portfolio_args = array(
    'post_type'      => 'portfolio',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
);

// Initialize query arrays
$tax_query = array();
$meta_query = array();

// Add Type filter (portfolio_category taxonomy or _category meta) - support multiple
if (!empty($filter_types)) {
    $type_slugs = array();
    $type_names = array();
    
    foreach ($filter_types as $filter_type) {
        // First try taxonomy
        $type_term = get_term_by('slug', $filter_type, 'portfolio_category');
        if ($type_term) {
            $type_slugs[] = $filter_type;
        } else {
            // Fallback to meta field - try to match by slug or name
            $category_name = str_replace('-', ' ', $filter_type);
            $category_name = ucwords($category_name);
            $type_names[] = $filter_type;
            $type_names[] = $category_name;
        }
    }
    
    // Add taxonomy query if we have taxonomy terms
    if (!empty($type_slugs)) {
        $tax_query[] = array(
            'taxonomy' => 'portfolio_category',
            'field'    => 'slug',
            'terms'    => $type_slugs,
            'operator' => 'IN',
        );
    }
    
    // Add meta query if we have meta-based categories
    if (!empty($type_names)) {
        $meta_query[] = array(
            'key'     => '_category',
            'value'   => array_unique($type_names),
            'compare' => 'IN',
        );
    }
}

// Add Year filter - support multiple years
if (!empty($filter_years)) {
    // Ensure years are properly formatted (handle both string and numeric)
    $year_values = array_map('trim', $filter_years);
    $year_values = array_filter($year_values); // Remove empty values
    
    if (!empty($year_values)) {
        // Normalize year values - extract 4-digit year numbers
        $normalized_years = array();
        foreach ($year_values as $year) {
            // Extract just the year number (4 digits)
            if (preg_match('/\b(\d{4})\b/', $year, $matches)) {
                $year_clean = $matches[1];
                if (!in_array($year_clean, $normalized_years)) {
                    $normalized_years[] = $year_clean;
                }
            }
        }
        
        if (!empty($normalized_years)) {
            // Query for _year meta field - CHAR type handles both string and numeric storage
            $meta_query[] = array(
                'key'     => '_year',
                'value'   => $normalized_years,
                'compare' => 'IN',
                'type'    => 'CHAR',
            );
        }
    }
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

// Configure ordering based on setting
switch ($portfolio_order) {
    case 'date_asc':
        $portfolio_args['orderby'] = 'date';
        $portfolio_args['order'] = 'ASC';
        break;
    case 'title_asc':
        $portfolio_args['orderby'] = 'title';
        $portfolio_args['order'] = 'ASC';
        break;
    case 'title_desc':
        $portfolio_args['orderby'] = 'title';
        $portfolio_args['order'] = 'DESC';
        break;
    case 'menu_order':
        $portfolio_args['orderby'] = 'menu_order';
        $portfolio_args['order'] = 'ASC';
        break;
    case 'date_desc':
    default:
        $portfolio_args['orderby'] = 'date';
        $portfolio_args['order'] = 'DESC';
        break;
}

$portfolio_query = new WP_Query($portfolio_args);

// Get current filter values for building links (support arrays)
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
?>

<?php if ($portfolio_query->have_posts()) : ?>
    <div class="projects-grid" id="projects-grid">
        <?php while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
            $portfolio_post = $portfolio_query->post;
            $portfolio_post_id = $portfolio_post->ID;
            $year = get_post_meta( $portfolio_post_id, '_year', true );
            if ( ! $year ) {
                $year = get_the_date( 'Y', $portfolio_post );
            }

            // Get Type from taxonomy first, fallback to meta
            $type_terms = get_the_terms( $portfolio_post_id, 'portfolio_category' );
            $type_slug = '';
            $type_name = '';
            if ( $type_terms && ! is_wp_error( $type_terms ) ) {
                $first_term = reset( $type_terms );
                $type_slug = $first_term->slug;
                $type_name = $first_term->name;
            } else {
                $category = get_post_meta( $portfolio_post_id, '_category', true );
                if ( $category ) {
                    $type_slug = sanitize_title( $category );
                    $type_name = $category;
                }
            }

            $tags = get_the_terms( $portfolio_post_id, 'portfolio_tag' );
            $project_permalink = get_permalink( $portfolio_post );
            if ( ! $project_permalink ) {
                $project_permalink = '#';
            }
        ?>
            <article id="post-<?php echo esc_attr( $portfolio_post_id ); ?>" <?php post_class( 'project-card' ); ?>
                     data-year="<?php echo esc_attr( $year ); ?>"
                     data-type="<?php echo esc_attr( $type_slug ); ?>">
                <a href="<?php echo esc_url( $project_permalink ); ?>" class="project-card-link" style="text-decoration: none; color: inherit;">
                    <!-- Image Container -->
                    <div class="project-image-container">
                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail('portfolio-medium', array('class' => 'project-image'));
                        } else {
                            echo '<div class="project-image" style="width: 286px; height: 286px; background-color: #F3F4F6; border-radius: 7px;"></div>';
                        }
                        ?>
                    </div>
                    
                    <!-- Title and Info Container -->
                    <div class="project-info-container">
                        <h2 class="project-title"><?php the_title(); ?></h2>
                        <?php if ($year) : ?>
                            <div class="project-year"><?php echo esc_html($year); ?></div>
                        <?php endif; ?>
                    </div>
                </a>
                
                <!-- Tags Container with Clickable Type Labels (Outside main link to prevent nesting) -->
                <div class="project-tags">
                    <?php
                    $all_categories = array();
                    
                    // Add all Type terms
                    foreach ( $type_slugs as $i => $type_slug ) {
                        $type_name = isset( $type_names[ $i ] ) ? $type_names[ $i ] : $type_slug;
                        $type_link = home_url('/');
                        $type_params = array();
                        if ( ! empty( $current_years ) ) {
                            foreach ( $current_years as $year_filter ) {
                                $type_params['year[]'][] = $year_filter;
                            }
                        }
                        $new_types = $current_types;
                        if ( in_array( $type_slug, $current_types ) ) {
                            $new_types = array_diff( $current_types, array( $type_slug ) );
                        } else {
                            $new_types[] = $type_slug;
                        }
                        if ( ! empty( $new_types ) ) {
                            foreach ( $new_types as $type ) {
                                $type_params['type[]'][] = $type;
                            }
                        }
                        $query_parts = array();
                        foreach ( $type_params as $key => $values ) {
                            if ( is_array( $values ) ) {
                                foreach ( $values as $value ) {
                                    $query_parts[] = urlencode( $key ) . '=' . urlencode( $value );
                                }
                            } else {
                                $query_parts[] = urlencode( $key ) . '=' . urlencode( $values );
                            }
                        }
                        if ( ! empty( $query_parts ) ) {
                            $type_link = $type_link . '?' . implode( '&', $query_parts );
                        }
                        $all_categories[] = array(
                            'name' => $type_name,
                            'slug' => $type_slug,
                            'link' => $type_link,
                            'is_link' => true
                        );
                    }
                    
                    // Add other tags
                    if ($tags && !is_wp_error($tags)) {
                        foreach ($tags as $tag) {
                            $all_categories[] = array(
                                'name' => $tag->name,
                                'slug' => $tag->slug,
                                'link' => '',
                                'is_link' => false
                            );
                        }
                    }
                    
                    // Display all categories with separators
                    if (!empty($all_categories)) {
                        $category_count = count($all_categories);
                        foreach ($all_categories as $index => $category) {
                            if ($category['is_link']) {
                                echo '<a href="' . esc_url($category['link']) . '" class="project-tag project-tag-link" data-tag="' . esc_attr($category['slug']) . '" data-filter-type="type" data-filter-value="' . esc_attr($category['slug']) . '" onclick="event.stopPropagation();">' . esc_html(strtoupper($category['name'])) . '</a>';
                            } else {
                                echo '<span class="project-tag" data-tag="' . esc_attr(strtolower($category['slug'])) . '">' . esc_html(strtoupper($category['name'])) . '</span>';
                            }
                            
                            // Add separator if not last item
                            if ($index < $category_count - 1) {
                                echo '<span class="project-tag-separator"> • </span>';
                            }
                        }
                    }
                    ?>
                </div>
            </article>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
    </div>
<?php else : ?>
    <p style="color: #999999; font-family: 'Inter', sans-serif; font-size: 16px;"><?php _e('No projects found.', 'custom-theme'); ?></p>
<?php endif; ?>
