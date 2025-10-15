/**
 * HRIS Admin Portal - Sidebar Functionality
 * Handles sidebar collapse/expand, mobile navigation, and menu interactions
 */

(function() {
    'use strict';
    
    // Sidebar configuration
    const SIDEBAR_CONFIG = {
        storageKey: 'hris_sidebar_collapsed',
        breakpoint: 768,
        animationDuration: 300
    };
    
    // DOM Elements
    let sidebar = null;
    let sidebarToggle = null;
    let menuToggle = null;
    let wrapper = null;
    let overlay = null;
    
    /**
     * Initialize sidebar functionality
     */
    function initSidebar() {
        // Get DOM elements
        sidebar = document.getElementById('sidebar');
        sidebarToggle = document.getElementById('sidebar-toggle');
        menuToggle = document.getElementById('menu-toggle');
        wrapper = document.querySelector('.wrapper');
        
        if (!sidebar || !wrapper) {
            console.warn('Sidebar elements not found');
            return;
        }
        
        // Create mobile overlay
        createMobileOverlay();
        
        // Set up event listeners
        setupEventListeners();
        
        // Restore sidebar state
        restoreSidebarState();
        
        // Handle resize events
        handleWindowResize();
        
        // Set active menu item
        setActiveMenuItem();
        
        console.log('Sidebar initialized');
    }
    
    /**
     * Create mobile overlay for sidebar
     */
    function createMobileOverlay() {
        overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        `;
        document.body.appendChild(overlay);
        
        // Close sidebar when overlay is clicked
        overlay.addEventListener('click', closeMobileSidebar);
    }
    
    /**
     * Set up all event listeners
     */
    function setupEventListeners() {
        // Desktop sidebar toggle
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }
        
        // Mobile menu toggle
        if (menuToggle) {
            menuToggle.addEventListener('click', toggleMobileSidebar);
        }
        
        // Window resize handler
        window.addEventListener('resize', debounce(handleWindowResize, 250));
        
        // Keyboard navigation
        document.addEventListener('keydown', handleKeyboardNavigation);
        
        // Menu item clicks
        const menuItems = sidebar.querySelectorAll('.sidebar-menu a');
        menuItems.forEach(item => {
            item.addEventListener('click', handleMenuItemClick);
        });
        
        // User dropdown toggle
        const userDropdown = document.querySelector('.user-dropdown-toggle');
        if (userDropdown) {
            userDropdown.addEventListener('click', toggleUserDropdown);
        }
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', closeDropdowns);
    }
    
    /**
     * Toggle sidebar collapse state
     */
    function toggleSidebar() {
        if (isMobile()) {
            toggleMobileSidebar();
            return;
        }
        
        const isCollapsed = sidebar.classList.contains('collapsed');
        
        if (isCollapsed) {
            expandSidebar();
        } else {
            collapseSidebar();
        }
    }
    
    /**
     * Collapse sidebar
     */
    function collapseSidebar() {
        sidebar.classList.add('collapsed');
        wrapper.classList.add('collapsed');
        
        // Store state
        localStorage.setItem(SIDEBAR_CONFIG.storageKey, 'true');
        
        // Trigger custom event
        dispatchSidebarEvent('collapsed');
        
        // Hide tooltips on collapsed state
        setTimeout(() => {
            if (sidebar.classList.contains('collapsed')) {
                addCollapsedTooltips();
            }
        }, SIDEBAR_CONFIG.animationDuration);
    }
    
    /**
     * Expand sidebar
     */
    function expandSidebar() {
        sidebar.classList.remove('collapsed');
        wrapper.classList.remove('collapsed');
        
        // Store state
        localStorage.setItem(SIDEBAR_CONFIG.storageKey, 'false');
        
        // Trigger custom event
        dispatchSidebarEvent('expanded');
        
        // Remove tooltips
        removeCollapsedTooltips();
    }
    
    /**
     * Toggle mobile sidebar
     */
    function toggleMobileSidebar() {
        const isOpen = sidebar.classList.contains('mobile-open');
        
        if (isOpen) {
            closeMobileSidebar();
        } else {
            openMobileSidebar();
        }
    }
    
    /**
     * Open mobile sidebar
     */
    function openMobileSidebar() {
        sidebar.classList.add('mobile-open');
        overlay.style.opacity = '1';
        overlay.style.visibility = 'visible';
        document.body.style.overflow = 'hidden';
        
        dispatchSidebarEvent('mobile-opened');
    }
    
    /**
     * Close mobile sidebar
     */
    function closeMobileSidebar() {
        sidebar.classList.remove('mobile-open');
        overlay.style.opacity = '0';
        overlay.style.visibility = 'hidden';
        document.body.style.overflow = '';
        
        dispatchSidebarEvent('mobile-closed');
    }
    
    /**
     * Handle window resize
     */
    function handleWindowResize() {
        if (window.innerWidth > SIDEBAR_CONFIG.breakpoint) {
            // Desktop mode
            closeMobileSidebar();
            sidebar.classList.remove('mobile-open');
        } else {
            // Mobile mode
            sidebar.classList.remove('collapsed');
            wrapper.classList.remove('collapsed');
            removeCollapsedTooltips();
        }
    }
    
    /**
     * Restore sidebar state from localStorage
     */
    function restoreSidebarState() {
        if (isMobile()) return;
        
        const isCollapsed = localStorage.getItem(SIDEBAR_CONFIG.storageKey) === 'true';
        
        if (isCollapsed) {
            // Add classes without animation first
            sidebar.style.transition = 'none';
            wrapper.style.transition = 'none';
            
            sidebar.classList.add('collapsed');
            wrapper.classList.add('collapsed');
            
            // Restore transitions after a frame
            requestAnimationFrame(() => {
                sidebar.style.transition = '';
                wrapper.style.transition = '';
                
                setTimeout(() => {
                    addCollapsedTooltips();
                }, 100);
            });
        }
    }
    
    /**
     * Set active menu item based on current URL
     */
    function setActiveMenuItem() {
        const currentPath = window.location.pathname;
        const menuItems = sidebar.querySelectorAll('.sidebar-menu li');
        
        menuItems.forEach(item => {
            const link = item.querySelector('a');
            if (link) {
                const href = link.getAttribute('href');
                
                // Remove existing active class
                item.classList.remove('active');
                
                // Check if current path matches or starts with menu item path
                if (currentPath === href || (href !== '/' && currentPath.startsWith(href))) {
                    item.classList.add('active');
                }
            }
        });
    }
    
    /**
     * Handle menu item clicks
     */
    function handleMenuItemClick(e) {
        const menuItem = e.currentTarget.parentElement;
        const allMenuItems = sidebar.querySelectorAll('.sidebar-menu li');
        
        // Remove active class from all items
        allMenuItems.forEach(item => item.classList.remove('active'));
        
        // Add active class to clicked item
        menuItem.classList.add('active');
        
        // Close mobile sidebar after selection
        if (isMobile()) {
            setTimeout(closeMobileSidebar, 150);
        }
        
        // Dispatch menu change event
        const href = e.currentTarget.getAttribute('href');
        dispatchSidebarEvent('menu-changed', { href: href, element: menuItem });
    }
    
    /**
     * Handle keyboard navigation
     */
    function handleKeyboardNavigation(e) {
        // ESC key closes mobile sidebar
        if (e.key === 'Escape' && sidebar.classList.contains('mobile-open')) {
            closeMobileSidebar();
            return;
        }
        
        // Ctrl/Cmd + B toggles sidebar
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            toggleSidebar();
            return;
        }
        
        // Arrow key navigation in sidebar menu
        if (document.activeElement && sidebar.contains(document.activeElement)) {
            const menuLinks = Array.from(sidebar.querySelectorAll('.sidebar-menu a'));
            const currentIndex = menuLinks.indexOf(document.activeElement);
            
            if (e.key === 'ArrowDown' && currentIndex < menuLinks.length - 1) {
                e.preventDefault();
                menuLinks[currentIndex + 1].focus();
            } else if (e.key === 'ArrowUp' && currentIndex > 0) {
                e.preventDefault();
                menuLinks[currentIndex - 1].focus();
            }
        }
    }
    
    /**
     * Toggle user dropdown menu
     */
    function toggleUserDropdown(e) {
        e.stopPropagation();
        const dropdown = e.currentTarget.closest('.user-dropdown');
        const isActive = dropdown.classList.contains('active');
        
        // Close all other dropdowns first
        closeDropdowns();
        
        if (!isActive) {
            dropdown.classList.add('active');
        }
    }
    
    /**
     * Close all dropdowns
     */
    function closeDropdowns(e) {
        const dropdowns = document.querySelectorAll('.user-dropdown.active');
        dropdowns.forEach(dropdown => {
            if (!e || !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
        
        // Also close any table action dropdowns
        const tableDropdowns = document.querySelectorAll('.table-actions-dropdown.active');
        tableDropdowns.forEach(dropdown => {
            if (!e || !dropdown.contains(e.target)) {
                dropdown.classList.remove('active');
            }
        });
    }
    
    /**
     * Add tooltips for collapsed sidebar menu items
     */
    function addCollapsedTooltips() {
        if (isMobile()) return;
        
        const menuItems = sidebar.querySelectorAll('.sidebar-menu li a');
        menuItems.forEach(item => {
            const text = item.querySelector('span').textContent.trim();
            item.setAttribute('title', text);
            item.setAttribute('data-tooltip', text);
        });
    }
    
    /**
     * Remove tooltips from sidebar menu items
     */
    function removeCollapsedTooltips() {
        const menuItems = sidebar.querySelectorAll('.sidebar-menu li a');
        menuItems.forEach(item => {
            item.removeAttribute('title');
            item.removeAttribute('data-tooltip');
        });
    }
    
    /**
     * Check if current viewport is mobile
     */
    function isMobile() {
        return window.innerWidth <= SIDEBAR_CONFIG.breakpoint;
    }
    
    /**
     * Dispatch custom sidebar events
     */
    function dispatchSidebarEvent(eventName, detail = {}) {
        const event = new CustomEvent('sidebar:' + eventName, {
            detail: detail,
            bubbles: true
        });
        document.dispatchEvent(event);
    }
    
    /**
     * Debounce function for performance optimization
     */
    function debounce(func, wait, immediate) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            
            if (callNow) func.apply(context, args);
        };
    }
    
    /**
     * Public API for external access
     */
    window.HRISSidebar = {
        toggle: toggleSidebar,
        collapse: collapseSidebar,
        expand: expandSidebar,
        isCollapsed: function() {
            return sidebar && sidebar.classList.contains('collapsed');
        },
        isMobileOpen: function() {
            return sidebar && sidebar.classList.contains('mobile-open');
        },
        setActiveMenuItem: setActiveMenuItem,
        
        // Events that can be listened to:
        // sidebar:collapsed, sidebar:expanded, sidebar:mobile-opened, 
        // sidebar:mobile-closed, sidebar:menu-changed
    };
    
    // Auto-initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebar);
    } else {
        initSidebar();
    }
    
    // Also initialize if called after DOM is ready
    if (typeof window.initializeSidebar === 'undefined') {
        window.initializeSidebar = initSidebar;
    }
    
})();

/**
 * Additional sidebar utilities and enhancements
 */

// Sidebar search functionality
(function() {
    'use strict';
    
    let searchInput = null;
    let menuItems = [];
    let originalMenuItems = [];
    
    function initSidebarSearch() {
        // Create search input if it doesn't exist
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;
        
        // Check if search already exists
        searchInput = sidebar.querySelector('.sidebar-search input');
        if (!searchInput) {
            createSearchInput();
        }
        
        // Cache menu items
        menuItems = Array.from(sidebar.querySelectorAll('.sidebar-menu li'));
        originalMenuItems = menuItems.slice(); // Clone array
        
        setupSearchFunctionality();
    }
    
    function createSearchInput() {
        const sidebar = document.getElementById('sidebar');
        const sidebarUser = sidebar.querySelector('.sidebar-user');
        
        const searchContainer = document.createElement('div');
        searchContainer.className = 'sidebar-search';
        searchContainer.style.cssText = `
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            display: none;
        `;
        
        searchContainer.innerHTML = `
            <div class="search-input-group" style="position: relative;">
                <i class="fas fa-search search-icon" style="
                    position: absolute;
                    left: 12px;
                    top: 50%;
                    transform: translateY(-50%);
                    color: var(--text-muted);
                    font-size: 14px;
                    z-index: 2;
                "></i>
                <input type="text" placeholder="Search menu..." class="search-input" style="
                    width: 100%;
                    padding: 8px 32px 8px 36px;
                    border: 1px solid var(--border-color);
                    border-radius: 6px;
                    background-color: var(--bg-secondary);
                    font-size: 13px;
                    transition: all 0.2s ease;
                ">
                <button type="button" class="search-clear" style="
                    position: absolute;
                    right: 8px;
                    top: 50%;
                    transform: translateY(-50%);
                    width: 20px;
                    height: 20px;
                    border: none;
                    background: none;
                    color: var(--text-muted);
                    cursor: pointer;
                    border-radius: 50%;
                    display: none;
                    align-items: center;
                    justify-content: center;
                    font-size: 12px;
                ">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        // Insert after user section
        sidebarUser.parentNode.insertBefore(searchContainer, sidebarUser.nextSibling);
        searchInput = searchContainer.querySelector('input');
        
        // Show search when sidebar is expanded
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    const isCollapsed = sidebar.classList.contains('collapsed');
                    searchContainer.style.display = isCollapsed ? 'none' : 'block';
                }
            });
        });
        
        observer.observe(sidebar, { attributes: true });
        
        // Initially show/hide based on current state
        const isCollapsed = sidebar.classList.contains('collapsed');
        searchContainer.style.display = isCollapsed ? 'none' : 'block';
    }
    
    function setupSearchFunctionality() {
        if (!searchInput) return;
        
        const clearButton = searchInput.parentElement.querySelector('.search-clear');
        
        // Search input handler
        searchInput.addEventListener('input', debounce(handleSearch, 200));
        
        // Clear button handler
        if (clearButton) {
            clearButton.addEventListener('click', clearSearch);
        }
        
        // ESC key clears search
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                clearSearch();
            }
        });
        
        // Focus styles
        searchInput.addEventListener('focus', function() {
            this.style.borderColor = 'var(--primary-color)';
            this.style.backgroundColor = 'var(--bg-primary)';
            this.style.boxShadow = '0 0 0 3px rgba(37, 99, 235, 0.1)';
        });
        
        searchInput.addEventListener('blur', function() {
            this.style.borderColor = 'var(--border-color)';
            this.style.backgroundColor = 'var(--bg-secondary)';
            this.style.boxShadow = 'none';
        });
    }
    
    function handleSearch(e) {
        const query = e.target.value.toLowerCase().trim();
        const clearButton = searchInput.parentElement.querySelector('.search-clear');
        
        if (query === '') {
            showAllMenuItems();
            clearButton.style.display = 'none';
            return;
        }
        
        clearButton.style.display = 'flex';
        filterMenuItems(query);
    }
    
    function filterMenuItems(query) {
        let hasVisibleItems = false;
        
        menuItems.forEach(item => {
            const link = item.querySelector('a');
            const span = link.querySelector('span');
            
            if (span) {
                const text = span.textContent.toLowerCase();
                
                if (text.includes(query)) {
                    item.style.display = 'block';
                    highlightText(span, query);
                    hasVisibleItems = true;
                } else {
                    item.style.display = 'none';
                }
            }
        });
        
        // Show "no results" message if no items match
        showNoResultsMessage(!hasVisibleItems, query);
    }
    
    function showAllMenuItems() {
        menuItems.forEach(item => {
            item.style.display = 'block';
            const span = item.querySelector('a span');
            if (span) {
                span.innerHTML = span.textContent; // Remove highlights
            }
        });
        hideNoResultsMessage();
    }
    
    function clearSearch() {
        searchInput.value = '';
        showAllMenuItems();
        const clearButton = searchInput.parentElement.querySelector('.search-clear');
        clearButton.style.display = 'none';
        searchInput.focus();
    }
    
    function highlightText(element, query) {
        const text = element.textContent;
        const regex = new RegExp(`(${escapeRegExp(query)})`, 'gi');
        element.innerHTML = text.replace(regex, '<mark style="background-color: rgba(37, 99, 235, 0.2); color: var(--primary-color); padding: 1px 2px; border-radius: 2px;">$1</mark>');
    }
    
    function showNoResultsMessage(show, query) {
        let noResultsMessage = document.querySelector('.sidebar-no-results');
        
        if (show && !noResultsMessage) {
            noResultsMessage = document.createElement('div');
            noResultsMessage.className = 'sidebar-no-results';
            noResultsMessage.style.cssText = `
                padding: 20px;
                text-align: center;
                color: var(--text-muted);
                font-size: 14px;
            `;
            noResultsMessage.innerHTML = `
                <i class="fas fa-search" style="font-size: 24px; margin-bottom: 8px; opacity: 0.5;"></i>
                <p style="margin: 0;">No menu items found for "<strong>${escapeHtml(query)}</strong>"</p>
            `;
            
            const sidebarMenu = document.querySelector('.sidebar-menu');
            sidebarMenu.parentNode.insertBefore(noResultsMessage, sidebarMenu.nextSibling);
        } else if (!show && noResultsMessage) {
            noResultsMessage.remove();
        }
    }
    
    function hideNoResultsMessage() {
        const noResultsMessage = document.querySelector('.sidebar-no-results');
        if (noResultsMessage) {
            noResultsMessage.remove();
        }
    }
    
    function escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Initialize search when sidebar is ready
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initSidebarSearch, 100);
    });
    
    // Listen for sidebar events
    document.addEventListener('sidebar:expanded', function() {
        setTimeout(initSidebarSearch, 100);
    });
    
})();

// Sidebar themes and customization
(function() {
    'use strict';
    
    const THEME_STORAGE_KEY = 'hris_sidebar_theme';
    
    function initSidebarThemes() {
        const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
        if (savedTheme) {
            applySidebarTheme(savedTheme);
        }
        
        // Add theme switcher if it doesn't exist
        createThemeSwitcher();
    }
    
    function createThemeSwitcher() {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;
        
        // Check if theme switcher already exists
        if (sidebar.querySelector('.sidebar-theme-switcher')) return;
        
        const themeSwitcher = document.createElement('div');
        themeSwitcher.className = 'sidebar-theme-switcher';
        themeSwitcher.style.cssText = `
            padding: 12px 20px;
            border-top: 1px solid var(--border-color);
            margin-top: auto;
        `;
        
        themeSwitcher.innerHTML = `
            <div class="theme-options" style="display: flex; gap: 8px; justify-content: center;">
                <button class="theme-btn" data-theme="light" title="Light Theme" style="
                    width: 24px;
                    height: 24px;
                    border-radius: 50%;
                    border: 2px solid var(--border-color);
                    background: white;
                    cursor: pointer;
                    transition: all 0.2s ease;
                "></button>
                <button class="theme-btn" data-theme="dark" title="Dark Theme" style="
                    width: 24px;
                    height: 24px;
                    border-radius: 50%;
                    border: 2px solid var(--border-color);
                    background: #1f2937;
                    cursor: pointer;
                    transition: all 0.2s ease;
                "></button>
                <button class="theme-btn" data-theme="colored" title="Colored Theme" style="
                    width: 24px;
                    height: 24px;
                    border-radius: 50%;
                    border: 2px solid var(--border-color);
                    background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
                    cursor: pointer;
                    transition: all 0.2s ease;
                "></button>
            </div>
        `;
        
        // Add click handlers
        themeSwitcher.addEventListener('click', function(e) {
            if (e.target.matches('.theme-btn')) {
                const theme = e.target.getAttribute('data-theme');
                applySidebarTheme(theme);
                updateThemeButtons(theme);
            }
        });
        
        // Append to sidebar
        sidebar.appendChild(themeSwitcher);
        
        // Set initial active theme
        updateThemeButtons(getCurrentTheme());
    }
    
    function applySidebarTheme(theme) {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar) return;
        
        // Remove existing theme classes
        sidebar.classList.remove('sidebar-dark', 'sidebar-light', 'sidebar-colored');
        
        // Apply new theme
        switch (theme) {
            case 'dark':
                sidebar.classList.add('sidebar-dark');
                break;
            case 'colored':
                sidebar.classList.add('sidebar-colored');
                break;
            default:
                sidebar.classList.add('sidebar-light');
        }
        
        // Save theme preference
        localStorage.setItem(THEME_STORAGE_KEY, theme);
        
        // Dispatch theme change event
        const event = new CustomEvent('sidebar:theme-changed', {
            detail: { theme: theme },
            bubbles: true
        });
        document.dispatchEvent(event);
    }
    
    function updateThemeButtons(activeTheme) {
        const buttons = document.querySelectorAll('.theme-btn');
        buttons.forEach(button => {
            const theme = button.getAttribute('data-theme');
            if (theme === activeTheme) {
                button.style.boxShadow = '0 0 0 2px var(--primary-color)';
                button.style.transform = 'scale(1.1)';
            } else {
                button.style.boxShadow = 'none';
                button.style.transform = 'scale(1)';
            }
        });
    }
    
    function getCurrentTheme() {
        return localStorage.getItem(THEME_STORAGE_KEY) || 'light';
    }
    
    // Public API
    window.HRISSidebar = window.HRISSidebar || {};
    window.HRISSidebar.setTheme = applySidebarTheme;
    window.HRISSidebar.getTheme = getCurrentTheme;
    
    // Initialize themes
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initSidebarThemes, 200);
    });
    
})();

// Sidebar breadcrumbs integration
(function() {
    'use strict';
    
    function updateBreadcrumbs() {
        const activeMenuItem = document.querySelector('.sidebar-menu li.active a');
        const breadcrumbs = document.querySelector('.breadcrumbs');
        
        if (!activeMenuItem || !breadcrumbs) return;
        
        const menuText = activeMenuItem.querySelector('span').textContent;
        const currentPath = window.location.pathname;
        
        // Simple breadcrumb generation
        const pathParts = currentPath.split('/').filter(part => part);
        let breadcrumbHTML = '<a href="/admin">Dashboard</a>';
        
        if (pathParts.length > 1) {
            breadcrumbHTML += ' <i class="fas fa-chevron-right"></i> ';
            breadcrumbHTML += `<span>${menuText}</span>`;
        }
        
        breadcrumbs.innerHTML = breadcrumbHTML;
    }
    
    // Update breadcrumbs when menu changes
    document.addEventListener('sidebar:menu-changed', updateBreadcrumbs);
    document.addEventListener('DOMContentLoaded', updateBreadcrumbs);
    
})();