/**
 * Custom Theme JavaScript
 */

(function() {
    'use strict';
    
    // Filter Dropdown Functionality
    const filterButtons = document.querySelectorAll('.filter-button');
    const filterMenus = document.querySelectorAll('.filter-menu');
    const projectCards = document.querySelectorAll('.project-card');
    
    // Toggle filter menus
    filterButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const filterType = this.getAttribute('data-filter');
            const menu = document.getElementById(filterType + '-filter-menu');
            
            // Close all other menus
            filterMenus.forEach(m => {
                if (m !== menu) {
                    m.classList.remove('active');
                }
            });
            
            // Toggle current menu
            if (menu) {
                menu.classList.toggle('active');
            }
        });
    });
    
    // Close menus when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.filter-dropdown')) {
            filterMenus.forEach(menu => {
                menu.classList.remove('active');
            });
        }
    });
    
    // Multi-select checkbox filtering
    let selectedCategories = [];
    let selectedYears = [];
    
    // Handle category checkbox changes
    const categoryCheckboxes = document.querySelectorAll('.header-category-checkbox-input');
    categoryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                if (!selectedCategories.includes(this.value)) {
                    selectedCategories.push(this.value);
                }
            } else {
                selectedCategories = selectedCategories.filter(v => v !== this.value);
            }
            updateLabel('header-category-label', selectedCategories, 'Type');
            updateClearButton();
            applyFilters();
        });
    });
    
    // Handle year checkbox changes
    const yearCheckboxes = document.querySelectorAll('.header-year-checkbox-input');
    yearCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                if (!selectedYears.includes(this.value)) {
                    selectedYears.push(this.value);
                }
            } else {
                selectedYears = selectedYears.filter(v => v !== this.value);
            }
            updateLabel('header-year-label', selectedYears, 'Year');
            updateClearButton();
            applyFilters();
        });
    });
    
    // Clear filters button
    const clearButton = document.getElementById('header-clear-filters');
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            selectedCategories = [];
            selectedYears = [];
            
            categoryCheckboxes.forEach(cb => cb.checked = false);
            yearCheckboxes.forEach(cb => cb.checked = false);
            
            updateLabel('header-category-label', selectedCategories, 'Type');
            updateLabel('header-year-label', selectedYears, 'Year');
            updateClearButton();
            applyFilters();
        });
    }
    
    function updateLabel(labelId, selected, defaultText) {
        const label = document.getElementById(labelId);
        if (label) {
            if (selected.length === 0) {
                label.textContent = defaultText;
            } else {
                label.textContent = selected.length + ' selected';
            }
        }
    }
    
    function updateClearButton() {
        if (clearButton) {
            if (selectedCategories.length > 0 || selectedYears.length > 0) {
                clearButton.style.display = 'block';
            } else {
                clearButton.style.display = 'none';
            }
        }
    }
    
    // Apply filters to project cards
    function applyFilters() {
        projectCards.forEach(card => {
            let showCard = true;
            
            const cardYear = card.getAttribute('data-year');
            const cardType = card.getAttribute('data-type');
            
            // Filter by year
            if (selectedYears.length > 0) {
                if (!selectedYears.includes(cardYear)) {
                    showCard = false;
                }
            }
            
            // Filter by type (category)
            if (selectedCategories.length > 0 && showCard) {
                if (!selectedCategories.includes(cardType)) {
                    showCard = false;
                }
            }
            
            // Show/hide card
            if (showCard) {
                card.style.display = 'flex';
                setTimeout(() => {
                    card.style.opacity = '1';
                }, 10);
            } else {
                card.style.opacity = '0';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    }
    
    // Scroll to top button
    const scrollTopButton = document.querySelector('.scroll-top-button');
    if (scrollTopButton) {
        scrollTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Show/hide scroll to top button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollTopButton.style.opacity = '1';
                scrollTopButton.style.pointerEvents = 'auto';
            } else {
                scrollTopButton.style.opacity = '0.5';
                scrollTopButton.style.pointerEvents = 'none';
            }
        });
    }
    
    // Mailing list form submission (footer form)
    const footerMailingForm = document.getElementById('footer-mailing-form');
    if (footerMailingForm) {
        footerMailingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('.footer-mailing-input');
            const submitButton = this.querySelector('.footer-subscribe-button');
            const email = emailInput.value.trim();
            
            if (!email) {
                return;
            }
            
            // Disable form during submission
            submitButton.disabled = true;
            submitButton.textContent = 'Subscribing...';
            
            // Send AJAX request to save email
            const formData = new FormData();
            formData.append('action', 'subscribe_email');
            formData.append('email', email);
            
            fetch(customTheme.ajaxurl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    submitButton.textContent = 'Subscribed!';
                    emailInput.value = '';
                    
                    // Reset after 3 seconds
                    setTimeout(() => {
                        submitButton.disabled = false;
                        submitButton.textContent = 'Subscribe';
                    }, 3000);
                } else {
                    alert(data.data?.message || 'Subscription failed. Please try again.');
                    submitButton.disabled = false;
                    submitButton.textContent = 'Subscribe';
                }
            })
            .catch(error => {
                console.error('Subscription error:', error);
                alert('Subscription failed. Please try again.');
                submitButton.disabled = false;
                submitButton.textContent = 'Subscribe';
            });
        });
    }
    
    // Mailing list form submission (other forms)
    const mailingListForm = document.getElementById('mailing-list-form');
    if (mailingListForm) {
        mailingListForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('.mailing-list-input');
            const submitButton = this.querySelector('.subscribe-button');
            const email = emailInput.value.trim();
            
            if (!email) {
                return;
            }
            
            // Disable form during submission
            submitButton.disabled = true;
            submitButton.textContent = 'Subscribing...';
            
            // Send AJAX request to save email
            const formData = new FormData();
            formData.append('action', 'subscribe_email');
            formData.append('email', email);
            
            fetch(customTheme.ajaxurl || '/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    submitButton.textContent = 'Subscribed!';
                    submitButton.style.backgroundColor = '#00cc00';
                    emailInput.value = '';
                    
                    // Reset after 3 seconds
                    setTimeout(() => {
                        submitButton.disabled = false;
                        submitButton.textContent = 'Subscribe';
                        submitButton.style.backgroundColor = '#00ff00';
                    }, 3000);
                } else {
                    alert(data.data?.message || 'Subscription failed. Please try again.');
                    submitButton.disabled = false;
                    submitButton.textContent = 'Subscribe';
                }
            })
            .catch(error => {
                console.error('Subscription error:', error);
                alert('Subscription failed. Please try again.');
                submitButton.disabled = false;
                submitButton.textContent = 'Subscribe';
            });
        });
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
    
    // Add fade-in animation for project cards on load
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe project cards
    projectCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(card);
    });
    
    // Gallery Thumbnail Functionality (Single Post Page)
    const galleryThumbnails = document.querySelectorAll('.gallery-thumbnail');
    const projectFeaturedImage = document.querySelector('.project-featured-image');
    
    if (galleryThumbnails.length > 0 && projectFeaturedImage) {
        galleryThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const imageId = this.getAttribute('data-image-id');
                const thumbnailImg = this.querySelector('img');
                
                if (thumbnailImg && imageId) {
                    // Get full size image URL
                    const fullImageUrl = thumbnailImg.getAttribute('data-full-url') || 
                                        thumbnailImg.src.replace('-150x150', '').replace('-300x300', '').replace('-768x768', '');
                    
                    // Update main image
                    projectFeaturedImage.src = fullImageUrl;
                    projectFeaturedImage.style.opacity = '0';
                    
                    // Fade in new image
                    setTimeout(() => {
                        projectFeaturedImage.style.transition = 'opacity 0.5s';
                        projectFeaturedImage.style.opacity = '1';
                    }, 50);
                    
                    // Update active thumbnail
                    galleryThumbnails.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });
        
        // Preload full-size images for better performance
        galleryThumbnails.forEach(thumbnail => {
            const thumbnailImg = thumbnail.querySelector('img');
            if (thumbnailImg) {
                const fullImageUrl = thumbnailImg.src.replace('-150x150', '').replace('-300x300', '').replace('-768x768', '');
                const img = new Image();
                img.src = fullImageUrl;
                thumbnailImg.setAttribute('data-full-url', fullImageUrl);
            }
        });
    }
    
    // Keyboard navigation for project pages (uses .project-navigation-icons in content)
    if (document.body.classList.contains('single') && document.querySelector('.project-navigation-icons')) {
        document.addEventListener('keydown', function(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) {
                return;
            }
            const prevLink = document.querySelector('.project-nav-prev[href]');
            const nextLink = document.querySelector('.project-nav-next[href]');
            const closeLink = document.querySelector('.project-nav-close');
            if (e.key === 'ArrowLeft' && prevLink && prevLink.href && prevLink.href !== '#') {
                e.preventDefault();
                window.location.href = prevLink.href;
            } else if (e.key === 'ArrowRight' && nextLink && nextLink.href && nextLink.href !== '#') {
                e.preventDefault();
                window.location.href = nextLink.href;
            } else if (e.key === 'Escape' && closeLink) {
                e.preventDefault();
                window.location.href = closeLink.href;
            }
        });
    }
    
    // Header fade and filter visibility on homepage
    if (document.body.classList.contains('home') || document.body.classList.contains('front-page')) {
        const siteHeader = document.querySelector('.site-header');
        const headerFilters = document.querySelector('.header-filters');
        const projectsGrid = document.getElementById('projects-grid');
        const secondaryFooter = document.querySelector('.secondary-footer');
        
        if (siteHeader && headerFilters && projectsGrid) {
            let isGridInView = false;
            let isFooterAtHeader = false;
            
            // Function to check if footer has reached header
            function checkFooterPosition() {
                if (!secondaryFooter) {
                    isFooterAtHeader = false;
                    return;
                }
                
                const headerRect = siteHeader.getBoundingClientRect();
                const footerRect = secondaryFooter.getBoundingClientRect();
                
                // Check if footer top has reached or passed header bottom
                if (footerRect.top <= headerRect.bottom) {
                    isFooterAtHeader = true;
                    siteHeader.classList.add('hidden');
                } else {
                    isFooterAtHeader = false;
                    // Only show header if grid is in view
                    if (isGridInView) {
                        siteHeader.classList.remove('hidden');
                    }
                }
            }
            
            // Function to show/hide filters based on grid visibility
            function handleFilterVisibility(entries) {
                entries.forEach(entry => {
                    isGridInView = entry.isIntersecting;
                    
                    if (isGridInView && !isFooterAtHeader) {
                        // Grid is in view and footer hasn't reached header - show filters
                        headerFilters.classList.remove('hidden');
                        // Also ensure header is visible
                        siteHeader.classList.remove('hidden');
                    } else {
                        // Grid is not in view - hide filters
                        headerFilters.classList.add('hidden');
                    }
                });
            }
            
            // Set up Intersection Observer for grid visibility
            const gridObserver = new IntersectionObserver(handleFilterVisibility, {
                root: null,
                rootMargin: '0px 0px -20% 0px', // Trigger when grid is in viewport
                threshold: 0.1
            });
            
            gridObserver.observe(projectsGrid);
            
            // Check footer position on scroll
            let ticking = false;
            function onScroll() {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        checkFooterPosition();
                        ticking = false;
                    });
                    ticking = true;
                }
            }
            
            window.addEventListener('scroll', onScroll, { passive: true });
            
            // Initial check
            checkFooterPosition();
        }
    }

    // Logo invert when header is over dark background (footer) – runs on all pages
    (function() {
        const siteHeader = document.querySelector('.site-header');
        const secondaryFooter = document.querySelector('.secondary-footer');
        if (!siteHeader || !secondaryFooter) return;

        let ticking = false;
        function updateLogoInvert() {
            if (!ticking) {
                requestAnimationFrame(function() {
                    const headerRect = siteHeader.getBoundingClientRect();
                    const footerRect = secondaryFooter.getBoundingClientRect();
                    if (footerRect.top <= headerRect.bottom) {
                        siteHeader.classList.add('header-over-dark');
                    } else {
                        siteHeader.classList.remove('header-over-dark');
                    }
                    ticking = false;
                });
                ticking = true;
            }
        }
        window.addEventListener('scroll', updateLogoInvert, { passive: true });
        window.addEventListener('resize', updateLogoInvert);
        updateLogoInvert();
    })();

})();
