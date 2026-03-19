/**
 * Portfolio Filtering with Multi-Select Query Parameters
 * Handles multi-select dropdown changes and URL updates
 */

(function() {
    'use strict';
    
    // Only run on homepage - strict check
    if (!document.body.classList.contains('home') && !document.body.classList.contains('front-page')) {
        return;
    }
    
    // Additional check: don't run on single portfolio posts
    if (document.body.classList.contains('single-portfolio') || 
        (document.body.classList.contains('single') && document.querySelector('.single-project'))) {
        return;
    }
    
    const typeList = document.getElementById('filter-type-list');
    const yearList = document.getElementById('filter-year-list');
    const clearButton = document.getElementById('filter-clear');
    const typeToggle = document.getElementById('filter-type-toggle');
    const yearToggle = document.getElementById('filter-year-toggle');
    const typeWrapper = document.getElementById('filter-type-wrapper');
    const yearWrapper = document.getElementById('filter-year-wrapper');
    
    if (!typeList || !yearList) {
        return;
    }
    
    // Final safety check: ensure filters are actually on homepage
    const headerFilters = document.querySelector('.header-filters');
    if (!headerFilters || headerFilters.offsetParent === null) {
        return;
    }
    
    // Toggle dropdown visibility
    function toggleDropdown(filterType) {
        const toggle = filterType === 'type' ? typeToggle : yearToggle;
        const wrapper = filterType === 'type' ? typeWrapper : yearWrapper;
        const otherToggle = filterType === 'type' ? yearToggle : typeToggle;
        const otherWrapper = filterType === 'type' ? yearWrapper : typeWrapper;
        
        if (toggle && wrapper) {
            // Close the other dropdown
            if (otherToggle && otherWrapper) {
                otherToggle.classList.remove('active');
                otherWrapper.classList.remove('active');
            }
            
            // Toggle current dropdown
            const isActive = toggle.classList.contains('active');
            toggle.classList.toggle('active');
            wrapper.classList.toggle('active');
            
            // Arrow icons are handled by CSS, but ensure they're correct
            // CSS will show/hide based on .active class
        }
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.filter-dropdown')) {
            if (typeToggle && typeWrapper) {
                typeToggle.classList.remove('active');
                typeWrapper.classList.remove('active');
            }
            if (yearToggle && yearWrapper) {
                yearToggle.classList.remove('active');
                yearWrapper.classList.remove('active');
            }
        }
    });
    
    // Handle toggle button clicks
    if (typeToggle) {
        typeToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown('type');
        });
    }
    
    if (yearToggle) {
        yearToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            toggleDropdown('year');
        });
    }
    
    // Get current query parameters (support arrays)
    const urlParams = new URLSearchParams(window.location.search);
    const currentTypes = urlParams.getAll('type[]').length > 0 ? urlParams.getAll('type[]') : urlParams.getAll('type');
    const currentYears = urlParams.getAll('year[]').length > 0 ? urlParams.getAll('year[]') : urlParams.getAll('year');
    
    // Set initial selected values from URL (checkboxes are already set by PHP, but ensure consistency)
    if (typeList && currentTypes.length > 0) {
        const checkboxes = typeList.querySelectorAll('.filter-option-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = currentTypes.includes(checkbox.value);
        });
    }
    if (yearList && currentYears.length > 0) {
        const checkboxes = yearList.querySelectorAll('.filter-option-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = currentYears.includes(checkbox.value);
        });
    }
    
    // Update dropdown button text based on selected count
    function updateButtonText(filterType) {
        const toggle = filterType === 'type' ? typeToggle : yearToggle;
        const selectedValues = getSelectedValues(filterType);
        const defaultText = filterType === 'type' ? 'Type' : 'Year';
        const count = selectedValues.length;
        
        if (toggle) {
            const textSpan = toggle.querySelector('.filter-toggle-text');
            if (textSpan) {
                if (count > 0) {
                    textSpan.textContent = count + ' selected';
                } else {
                    textSpan.textContent = defaultText;
                }
            }
        }
    }
    
    // Update clear button visibility
    function updateClearButton() {
        const selectedTypes = getSelectedValues('type');
        const selectedYears = getSelectedValues('year');
        const hasFilters = selectedTypes.length > 0 || selectedYears.length > 0;
        if (clearButton) {
            clearButton.style.display = hasFilters ? 'inline-block' : 'none';
        }
    }
    
    // Update all button texts
    function updateAllButtonTexts() {
        updateButtonText('type');
        updateButtonText('year');
        updateClearButton();
    }
    
    // Get selected values as arrays from checkboxes
    function getSelectedValues(filterType) {
        const list = filterType === 'type' ? typeList : yearList;
        if (!list) return [];
        const checkboxes = list.querySelectorAll('.filter-option-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }
    
    // Update URL with new filter values
    function updateFilters() {
        const types = getSelectedValues('type');
        const years = getSelectedValues('year');
        
        const newParams = new URLSearchParams();
        
        // Add multiple type values
        types.forEach(type => {
            newParams.append('type[]', type);
        });
        
        // Add multiple year values
        years.forEach(year => {
            newParams.append('year[]', year);
        });
        
        // Build new URL
        const newUrl = newParams.toString() 
            ? window.location.pathname + '?' + newParams.toString()
            : window.location.pathname;
        
        // Reload page with new filters
        window.location.href = newUrl;
    }
    
    // Prevent clicks inside dropdown from closing it
    if (typeWrapper) {
        typeWrapper.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    if (yearWrapper) {
        yearWrapper.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
    
    // Handle checkbox changes
    if (typeList) {
        const typeCheckboxes = typeList.querySelectorAll('.filter-option-checkbox');
        typeCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateButtonText('type');
                updateFilters();
            });
        });
    }
    
    if (yearList) {
        const yearCheckboxes = yearList.querySelectorAll('.filter-option-checkbox');
        yearCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                updateButtonText('year');
                updateFilters();
            });
        });
    }
    
    // Handle clear button click
    if (clearButton) {
        clearButton.addEventListener('click', function(e) {
            e.preventDefault();
            // Uncheck all checkboxes
            if (typeList) {
                typeList.querySelectorAll('.filter-option-checkbox').forEach(cb => cb.checked = false);
            }
            if (yearList) {
                yearList.querySelectorAll('.filter-option-checkbox').forEach(cb => cb.checked = false);
            }
            // Navigate to homepage without query parameters
            window.location.href = window.location.pathname;
        });
    }
    
    // Initialize button texts and clear button visibility
    updateButtonText('type');
    updateButtonText('year');
    updateClearButton();
    
    // Helper function to toggle a filter value (used by category labels)
    window.toggleFilter = function(filterType, value) {
        const list = filterType === 'type' ? typeList : yearList;
        if (!list) return;
        const checkbox = list.querySelector(`.filter-option-checkbox[value="${value}"]`);
        
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
            updateButtonText(filterType);
            updateFilters();
        }
    };
})();

