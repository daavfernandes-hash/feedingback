<?php
/**
 * Single Post Template (Project Page)
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main single-project">
    <div class="container">
        <?php
        while (have_posts()) :
            the_post();
            $post_year = get_the_date('Y');
            $categories = get_the_category();
            $tags = get_the_tags();
            
            // Get gallery images from ACF or attachments
            $gallery_images = get_post_meta(get_the_ID(), 'gallery_images', true);
            if (!$gallery_images) {
                // Fallback: get all attached images
                $attachments = get_attached_media('image', get_the_ID());
                $gallery_images = array();
                foreach ($attachments as $attachment) {
                    $gallery_images[] = $attachment->ID;
                }
            }
            ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class('project-post'); ?>>
                <!-- Project Header -->
                <header class="project-header">
                    <div class="project-title-section">
                        <h1 class="project-title-large"><?php the_title(); ?></h1>
                        <div class="project-year-large"><?php echo esc_html($post_year); ?></div>
                    </div>
                    
                    <div class="project-description">
                        <?php
                        // Get excerpt or first part of content as description
                        if (has_excerpt()) {
                            echo '<p>' . wp_kses_post(get_the_excerpt()) . '</p>';
                        }
                        the_content();
                        ?>
                    </div>
                    
                    <?php if ($categories || $tags) : ?>
                        <div class="project-tags-section">
                            <?php
                            if ($categories) {
                                foreach ($categories as $category) {
                                    echo '<span class="project-tag-button">' . esc_html(strtoupper($category->name)) . '</span>';
                                }
                            }
                            if ($tags) {
                                foreach ($tags as $tag) {
                                    echo '<span class="project-tag-button">' . esc_html(strtoupper($tag->name)) . '</span>';
                                }
                            }
                            ?>
                        </div>
                    <?php endif; ?>
                </header>
                
                <!-- Main Project Image -->
                <div class="project-main-image">
                    <?php
                    if (has_post_thumbnail()) {
                        the_post_thumbnail('full', array('class' => 'project-featured-image'));
                    } else {
                        echo '<div class="project-featured-image-placeholder"></div>';
                    }
                    ?>
                </div>
                
                <!-- Gallery Section -->
                <?php if (!empty($gallery_images) && count($gallery_images) > 1) : ?>
                    <section class="project-gallery">
                        <h2 class="gallery-heading">Gallery</h2>
                        <div class="gallery-thumbnails">
                            <?php
                            // Show featured image as first thumbnail
                            if (has_post_thumbnail()) {
                                $thumbnail_id = get_post_thumbnail_id();
                                echo '<div class="gallery-thumbnail active" data-image-id="' . esc_attr($thumbnail_id) . '">';
                                echo get_the_post_thumbnail(get_the_ID(), 'thumbnail', array('class' => 'gallery-thumb'));
                                echo '</div>';
                            }
                            
                            // Show other gallery images
                            foreach ($gallery_images as $image_id) {
                                if ($image_id != get_post_thumbnail_id()) {
                                    echo '<div class="gallery-thumbnail" data-image-id="' . esc_attr($image_id) . '">';
                                    echo wp_get_attachment_image($image_id, 'thumbnail', false, array('class' => 'gallery-thumb'));
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </section>
                <?php endif; ?>
            </article>
            
            <?php
        endwhile;
        ?>
    </div>
    
    <!-- Biography Section -->
    <section class="biography-section">
        <div class="container">
            <div class="biography-header">
                <h2 class="biography-title">Biography</h2>
                <button class="scroll-top-button" aria-label="Scroll to top"></button>
            </div>
            <div class="biography-content">
                <?php
                // Get biography content from a page or custom field
                $biography_page = get_page_by_path('biography');
                if ($biography_page) {
                    echo apply_filters('the_content', $biography_page->post_content);
                } else {
                    // Default biography content
                    ?>
                    <p>Kusum Normoyle is a musician and artist whose work explores the intersection of sound, performance, and installation. Her practice focuses on creating immersive sonic experiences that challenge conventional listening practices.</p>
                    <p>Her work has been exhibited and performed internationally, including venues and festivals across Europe, Asia, and the Americas. She collaborates with artists, musicians, and institutions to create site-specific installations and performances.</p>
                    <p>Normoyle's practice is characterized by an experimental approach to sound design, incorporating field recordings, electronic synthesis, and live performance elements to create dynamic, evolving compositions.</p>
                    <?php
                }
                ?>
            </div>
            <div class="biography-contact">
                <a href="mailto:kusum@kusumnormoyle.net">kusum@kusumnormoyle.net</a>
                <a href="<?php echo esc_url(home_url('/cv')); ?>">artist CV</a>
                <a href="<?php echo esc_url(home_url('/professional-cv')); ?>">professional CV</a>
            </div>
        </div>
    </section>
    
    <!-- Mailing List Section -->
    <section class="mailing-list-section">
        <div class="container">
            <p class="mailing-list-prompt">To find out about upcoming events and performances, join the mailing list below.</p>
            <form class="mailing-list-form" id="mailing-list-form">
                <input 
                    type="email" 
                    class="mailing-list-input" 
                    placeholder="Enter your email" 
                    required
                    aria-label="Email address"
                >
                <button type="submit" class="subscribe-button">Subscribe</button>
            </form>
        </div>
    </section>
</main>

<?php
get_footer();
