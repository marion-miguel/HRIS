</div> <!-- End of content-wrapper -->
        <!-- Footer -->
        <footer class="main-footer">
            <div class="footer-left">
                <p>&copy; <?php echo date('Y'); ?> HRIS Admin Portal. All rights reserved.</p>
            </div>
            <div class="footer-right">
                <p>Version 1.0.0</p>
            </div>
        </footer>
    </div> <!-- End of main-content -->
</div> <!-- End of wrapper -->

<!-- Base JavaScript -->
<script src="<?php echo BASE_URL; ?>admin/assets/js/main.js"></script>
<script src="<?php echo BASE_URL; ?>admin/assets/js/sidebar.js"></script>
<!-- Page-specific JavaScript -->
<?php foreach($pageJs as $js): ?>
<script src="<?php echo BASE_URL; ?>admin/assets/js/<?php echo htmlspecialchars($js); ?>.js"></script>
<?php endforeach; ?>
<!-- Modal container for dynamic modals -->
<div id="modal-container" class="modal-container"></div>

<script>
    // Initialize common components
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize dropdowns
        initializeDropdowns();
        
        // Initialize notifications
        initializeNotifications();
        
        // Set active menu item
        highlightActiveMenu();
    });
    
    // Initialize dropdown menus
    function initializeDropdowns() {
        // User dropdown
        const userDropdownToggle = document.getElementById('user-dropdown-toggle');
        const userDropdownMenu = document.getElementById('user-dropdown-menu');
        
        if (userDropdownToggle && userDropdownMenu) {
            userDropdownToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdownMenu.classList.toggle('show');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function() {
                userDropdownMenu.classList.remove('show');
            });
        }
        
        // Notification dropdown
        const notificationToggle = document.getElementById('notification-toggle');
        const notificationDropdown = document.getElementById('notification-dropdown');
        
        if (notificationToggle && notificationDropdown) {
            notificationToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                notificationDropdown.classList.toggle('show');
                
                // Load notifications via AJAX when opening dropdown
                if (notificationDropdown.classList.contains('show')) {
                    loadNotifications();
                }
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!notificationDropdown.contains(e.target) && e.target !== notificationToggle) {
                    notificationDropdown.classList.remove('show');
                }
            });
        }
    }
    
    // Load notifications via AJAX
    function loadNotifications() {
        // This is a placeholder - implement actual AJAX call
        console.log('Loading notifications...');
        
        // Simulated notification loading
        // In production, replace with actual AJAX call to fetch notifications
        setTimeout(function() {
            const dropdownBody = document.querySelector('.notification-dropdown .dropdown-body');
            if (dropdownBody) {
                // For demo purposes, show some sample notifications
                if (Math.random() > 0.5) {
                    dropdownBody.innerHTML = `
                        <div class="notification-item unread">
                            <div class="notification-icon">
                                <i class="fa fa-user-plus"></i>
                            </div>
                            <div class="notification-content">
                                <p>New employee registration</p>
                                <span class="notification-time">5 minutes ago</span>
                            </div>
                        </div>
                        <div class="notification-item">
                            <div class="notification-icon">
                                <i class="fa fa-calendar-check"></i>
                            </div>
                            <div class="notification-content">
                                <p>Leave request pending approval</p>
                                <span class="notification-time">1 hour ago</span>
                            </div>
                        </div>
                    `;
                }
            }
        }, 300);
    }
    
    // Highlight active menu item
    function highlightActiveMenu() {
        const currentLocation = window.location.pathname;
        const menuItems = document.querySelectorAll('.sidebar-menu li a');
        
        menuItems.forEach(item => {
            const href = item.getAttribute('href');
            if (currentLocation.includes(href) && href !== '#' && href !== '') {
                item.parentElement.classList.add('active');
                
                // If item is in a submenu, expand parent
                const parentLi = item.closest('li.has-submenu');
                if (parentLi) {
                    parentLi.classList.add('active');
                    const submenu = parentLi.querySelector('.submenu');
                    if (submenu) {
                        submenu.style.display = 'block';
                    }
                }
            }
        });
    }
</script>
</body>
</html>