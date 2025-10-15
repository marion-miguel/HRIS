/**
 * HRIS Employee Portal Sidebar JavaScript
 *
 * This file handles all sidebar-related functionality including toggling,
 * responsive behavior, and menu highlighting.
 *
 * @version 1.0
 * @author HRIS Development Team
 */

// Lightweight sidebar toggle (if you add sidebar later)
document.addEventListener('DOMContentLoaded', function() {
    var btn = document.getElementById('sidebarToggle');
    if (!btn) return;
    btn.addEventListener('click', function() {
        document.body.classList.toggle('sidebar-collapsed');
    });
});

document.addEventListener('DOMContentLoaded', function() {
    initializeSidebar();
    highlightCurrentPage();
    handleMobileLayout();
});

/**
 * Initialize sidebar toggling and state persistence
 */
function initializeSidebar() {
    // DOM Elements
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const wrapper = document.querySelector('.wrapper');
    const menuToggle = document.getElementById('menu-toggle');
    
    // Toggle sidebar on sidebar-toggle click
    if (sidebarToggle && sidebar && wrapper) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            wrapper.classList.toggle('collapsed');
            
            // Store the sidebar state in localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebar_collapsed', isCollapsed ? '1' : '0');
        });
        
        // Apply stored sidebar state
        const sidebarState = localStorage.getItem('sidebar_collapsed');
        if (sidebarState === '1') {
            sidebar.classList.add('collapsed');
            wrapper.classList.add('collapsed');
        }
    }
    
    // Toggle sidebar on mobile menu button click
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('mobile-open');
            
            // Add overlay when sidebar is open on mobile
            let overlay = document.querySelector('.mobile-overlay');
            
            if (sidebar.classList.contains('mobile-open')) {
                if (!overlay) {
                    overlay = document.createElement('div');
                    overlay.className = 'mobile-overlay';
                    document.body.appendChild(overlay);
                    
                    // Close sidebar when overlay is clicked
                    overlay.addEventListener('click', function() {
                        sidebar.classList.remove('mobile-open');
                        overlay.remove();
                    });
                }
            } else if (overlay) {
                overlay.remove();
            }
        });
    }
    
    // Close sidebar on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && window.innerWidth <= 991) {
            if (sidebar && sidebar.classList.contains('mobile-open')) {
                sidebar.classList.remove('mobile-open');
                
                const overlay = document.querySelector('.mobile-overlay');
                if (overlay) {
                    overlay.remove();
                }
            }
        }
    });
    
    // Handle submenu toggling
    const subMenuToggles = document.querySelectorAll('.has-submenu');
    
    subMenuToggles.forEach(item => {
        const toggle = item.querySelector('.submenu-toggle');
        const submenu = item.querySelector('.submenu');
        
        if (toggle && submenu) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Toggle submenu
                submenu.classList.toggle('show');
                toggle.classList.toggle('active');
                
                // Store submenu state
                const isExpanded = submenu.classList.contains('show');
                const menuId = item.getAttribute('data-menu-id');
                
                if (menuId) {
                    // Store in localStorage
                    const expandedMenus = JSON.parse(localStorage.getItem('expanded_menus') || '{}');
                    expandedMenus[menuId] = isExpanded;
                    localStorage.setItem('expanded_menus', JSON.stringify(expandedMenus));
                }
            });
            
            // Apply stored submenu state
            const menuId = item.getAttribute('data-menu-id');
            if (menuId) {
                const expandedMenus = JSON.parse(localStorage.getItem('expanded_menus') || '{}');
                if (expandedMenus[menuId]) {
                    submenu.classList.add('show');
                    toggle.classList.add('active');
                }
            }
        }
    });
}

/**
 * Highlight the current page in the sidebar
 */
function highlightCurrentPage() {
    // Get current URL path
    const currentPath = window.location.pathname;
    const menuItems = document.querySelectorAll('.sidebar-menu a');
    let activeItemFound = false;
    
    menuItems.forEach(item => {
        const href = item.getAttribute('href');
        
        // Reset active state
        item.parentElement.classList.remove('active');
        
        // Skip if href is '#' or empty
        if (!href || href === '#') {
            return;
        }
        
        // Extract path from href
        let itemPath = href;
        if (href.includes('://')) {
            const url = new URL(href);
            itemPath = url.pathname;
        }
        
        // Check if current path matches or is a child of this menu item
        if (currentPath === itemPath || 
            (currentPath.startsWith(itemPath) && itemPath !== '/' && itemPath !== '/employee/')) {
            
            item.parentElement.classList.add('active');
            activeItemFound = true;
            
            // Expand parent submenu if inside a submenu
            const parentSubmenu = item.closest('.submenu');
            if (parentSubmenu) {
                parentSubmenu.classList.add('show');
                
                const parentMenuItem = parentSubmenu.closest('.has-submenu');
                if (parentMenuItem) {
                    const toggle = parentMenuItem.querySelector('.submenu-toggle');
                    if (toggle) {
                        toggle.classList.add('active');
                    }
                }
            }
        }
    });
    
    // If no exact match was found, try to match by controller
    if (!activeItemFound) {
        // Extract controller from URL
        let controller = '';
        const urlMatch = currentPath.match(/\/employee\/([^\/]+)/);
        
        if (urlMatch && urlMatch[1]) {
            controller = urlMatch[1];
            
            menuItems.forEach(item => {
                const href = item.getAttribute('href');
                
                if (href && href.includes(`/${controller}`)) {
                    item.parentElement.classList.add('active');
                    
                    // Expand parent submenu if inside a submenu
                    const parentSubmenu = item.closest('.submenu');
                    if (parentSubmenu) {
                        parentSubmenu.classList.add('show');
                        
                        const parentMenuItem = parentSubmenu.closest('.has-submenu');
                        if (parentMenuItem) {
                            const toggle = parentMenuItem.querySelector('.submenu-toggle');
                            if (toggle) {
                                toggle.classList.add('active');
                            }
                        }
                    }
                }
            });
        }
    }
}

/**
 * Handle responsive behavior and mobile layout
 */
function handleMobileLayout() {
    const sidebar = document.getElementById('sidebar');
    const wrapper = document.querySelector('.wrapper');
    
    // Handle resize events
    window.addEventListener('resize', debounce(function() {
        if (window.innerWidth <= 991) {
            // Mobile view
            wrapper.classList.remove('collapsed');
            
            // Close mobile sidebar if open
            if (sidebar && sidebar.classList.contains('mobile-open')) {
                sidebar.classList.remove('mobile-open');
                
                const overlay = document.querySelector('.mobile-overlay');
                if (overlay) {
                    overlay.remove();
                }
            }
        } else {
            // Desktop view
            const sidebarState = localStorage.getItem('sidebar_collapsed');
            
            if (sidebarState === '1') {
                sidebar.classList.add('collapsed');
                wrapper.classList.add('collapsed');
            } else {
                sidebar.classList.remove('collapsed');
                wrapper.classList.remove('collapsed');
            }
        }
    }, 250));
    
    // Initial check on page load
    if (window.innerWidth <= 991) {
        wrapper.classList.remove('collapsed');
    }
}

/**
 * Debounce function to limit how often a function can be called
 * (Defined here to avoid dependency on main.js)
 * 
 * @param {Function} func - The function to debounce
 * @param {number} wait - The debounce time in milliseconds
 * @returns {Function} - The debounced function
 */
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