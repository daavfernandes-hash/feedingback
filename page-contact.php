<?php
/**
 * Template Name: Contact Page
 * Template for displaying the contact page
 *
 * @package Feedingback
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container" style="max-width: 800px;">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('contact-page'); ?>>
                
                <!-- Page Header -->
                <div class="contact-page-header" style="margin-bottom: 3rem;">
                    <h1 class="contact-title" style="font-size: 2.5rem; font-weight: 300; color: #ffffff; text-transform: uppercase; letter-spacing: 0.05em;">
                        <?php the_title(); ?>
                    </h1>
                </div>

                <?php if (post_password_required()) : ?>
                    <!-- Password Protected Content -->
                    <div class="password-protected-content">
                        <div class="password-form-container">
                            <?php echo get_the_password_form(); ?>
                        </div>
                    </div>
                <?php else : ?>
                    <!-- Contact Form -->
                <form id="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="contact-form">
                    <input type="hidden" name="action" value="submit_contact_form">
                    <?php wp_nonce_field('contact_form_action', 'contact_form_nonce'); ?>

                    <!-- Name Field -->
                    <div class="form-field">
                        <label for="contact-name" style="display: block; margin-bottom: 0.5rem; color: #cccccc; font-size: 0.9rem;">
                            Name <span style="color: #ff0000;">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="contact-name" 
                            name="contact_name" 
                            required 
                            class="contact-input"
                            placeholder="Your name"
                        >
                    </div>

                    <!-- Email Field -->
                    <div class="form-field">
                        <label for="contact-email" style="display: block; margin-bottom: 0.5rem; color: #cccccc; font-size: 0.9rem;">
                            Email <span style="color: #ff0000;">*</span>
                        </label>
                        <input 
                            type="email" 
                            id="contact-email" 
                            name="contact_email" 
                            required 
                            class="contact-input"
                            placeholder="your@email.com"
                        >
                    </div>

                    <!-- Message Field -->
                    <div class="form-field">
                        <label for="contact-message" style="display: block; margin-bottom: 0.5rem; color: #cccccc; font-size: 0.9rem;">
                            Message <span style="color: #ff0000;">*</span>
                        </label>
                        <textarea 
                            id="contact-message" 
                            name="contact_message" 
                            required 
                            rows="6" 
                            class="contact-textarea"
                            placeholder="Your message..."
                        ></textarea>
                    </div>

                    <!-- Status Messages -->
                    <div id="form-status" class="form-status" style="display: none; padding: 1rem; margin-bottom: 1rem; border-radius: 4px;"></div>

                    <!-- Buttons -->
                    <div class="form-buttons" style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                        <button 
                            type="submit" 
                            id="submit-button"
                            class="contact-submit-button"
                        >
                            Send Message
                        </button>
                        <button 
                            type="reset" 
                            class="contact-reset-button"
                        >
                            Clear
                        </button>
                    </div>
                </form>
                <?php endif; ?>

            </article>
        <?php endwhile; ?>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact-form');
    const statusDiv = document.getElementById('form-status');
    const submitButton = document.getElementById('submit-button');

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            submitButton.disabled = true;
            submitButton.textContent = 'Sending...';
            
            const formData = new FormData(form);
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
            })
            .then(response => response.text())
            .then(data => {
                statusDiv.style.display = 'block';
                statusDiv.style.backgroundColor = '#00ff00';
                statusDiv.style.color = '#000000';
                statusDiv.textContent = 'Message sent successfully!';
                form.reset();
                
                submitButton.disabled = false;
                submitButton.textContent = 'Send Message';
                
                setTimeout(function() {
                    statusDiv.style.display = 'none';
                }, 5000);
            })
            .catch(error => {
                statusDiv.style.display = 'block';
                statusDiv.style.backgroundColor = '#ff0000';
                statusDiv.style.color = '#ffffff';
                statusDiv.textContent = 'There was an error. Please try again.';
                
                submitButton.disabled = false;
                submitButton.textContent = 'Send Message';
            });
        });
    }
});
</script>

<?php get_footer(); ?>

