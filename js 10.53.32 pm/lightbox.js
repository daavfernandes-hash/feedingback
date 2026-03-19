/**
 * Simple Lightbox for Gallery
 * Supports images, videos, and embeds
 */

(function() {
    'use strict';
    
    // Create lightbox HTML structure
    const lightboxHTML = `
        <div id="project-lightbox" class="project-lightbox" style="display: none;">
            <div class="lightbox-backdrop"></div>
            <div class="lightbox-content">
                <button class="lightbox-close" aria-label="Close lightbox">
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.5 1.5L13.5 13.5M1.5 13.5L13.5 1.5" stroke="#ffffff"/>
                    </svg>
                </button>
                <button class="lightbox-prev" aria-label="Previous">
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 14L3 7.5L10 1" stroke="#ffffff" stroke-linecap="square"/>
                    </svg>
                </button>
                <button class="lightbox-next" aria-label="Next">
                    <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 14L12 7.5L5 1" stroke="#ffffff" stroke-linecap="square"/>
                    </svg>
                </button>
                <div class="lightbox-media"></div>
                <div class="lightbox-caption"></div>
            </div>
        </div>
    `;
    
    // Inject lightbox HTML
    document.body.insertAdjacentHTML('beforeend', lightboxHTML);
    
    const lightbox = document.getElementById('project-lightbox');
    const lightboxMedia = lightbox.querySelector('.lightbox-media');
    const lightboxCaption = lightbox.querySelector('.lightbox-caption');
    const lightboxClose = lightbox.querySelector('.lightbox-close');
    const lightboxPrev = lightbox.querySelector('.lightbox-prev');
    const lightboxNext = lightbox.querySelector('.lightbox-next');
    const lightboxBackdrop = lightbox.querySelector('.lightbox-backdrop');
    
    let currentItems = [];
    let currentIndex = 0;
    
    // Open lightbox
    function openLightbox(items, index) {
        currentItems = items;
        currentIndex = index;
        updateLightbox();
        lightbox.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
    
    // Close lightbox
    function closeLightbox() {
        lightbox.style.display = 'none';
        document.body.style.overflow = '';
        lightboxMedia.innerHTML = '';
        lightboxCaption.textContent = '';
    }
    
    // Update lightbox content
    function updateLightbox() {
        if (currentItems.length === 0) return;
        
        const item = currentItems[currentIndex];
        lightboxMedia.innerHTML = '';
        lightboxCaption.textContent = '';
        
        if (item.type === 'image') {
            const img = document.createElement('img');
            img.src = item.url;
            img.alt = item.caption || '';
            img.style.maxWidth = '100%';
            img.style.maxHeight = '90vh';
            img.style.objectFit = 'contain';
            lightboxMedia.appendChild(img);
        } else if (item.type === 'video') {
            const videoContainer = document.createElement('div');
            videoContainer.className = 'lightbox-video-container';
            videoContainer.innerHTML = item.embed;
            lightboxMedia.appendChild(videoContainer);
        } else if (item.type === 'embed') {
            const embedContainer = document.createElement('div');
            embedContainer.className = 'lightbox-embed-container';
            embedContainer.innerHTML = item.embed;
            lightboxMedia.appendChild(embedContainer);
        }
        
        if (item.caption) {
            lightboxCaption.textContent = item.caption;
        }
        
        // Update navigation buttons
        lightboxPrev.style.display = currentIndex > 0 ? 'flex' : 'none';
        lightboxNext.style.display = currentIndex < currentItems.length - 1 ? 'flex' : 'none';
    }
    
    // Navigate
    function showPrev() {
        if (currentIndex > 0) {
            currentIndex--;
            updateLightbox();
        }
    }
    
    function showNext() {
        if (currentIndex < currentItems.length - 1) {
            currentIndex++;
            updateLightbox();
        }
    }
    
    // Event listeners
    lightboxClose.addEventListener('click', closeLightbox);
    lightboxBackdrop.addEventListener('click', closeLightbox);
    lightboxPrev.addEventListener('click', showPrev);
    lightboxNext.addEventListener('click', showNext);
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (lightbox.style.display === 'none') return;
        
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            showPrev();
        } else if (e.key === 'ArrowRight') {
            showNext();
        }
    });
    
    // Initialize gallery items
    function initGallery() {
        const galleryItems = document.querySelectorAll('.gallery-item');
        if (galleryItems.length > 0) {
            const items = Array.from(galleryItems).map(item => {
                const dataDiv = item.querySelector('.gallery-item-data');
                return {
                    type: item.dataset.type,
                    url: dataDiv ? (dataDiv.dataset.url || '') : '',
                    embed: dataDiv ? (dataDiv.dataset.embed || '') : '',
                    caption: item.dataset.caption || ''
                };
            });
            
            galleryItems.forEach((item, index) => {
                item.style.cursor = 'pointer';
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    openLightbox(items, index);
                });
            });
        }
    }
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initGallery);
    } else {
        initGallery();
    }
})();
