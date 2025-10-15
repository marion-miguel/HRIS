</div> <!-- End of content-wrapper -->
        <!-- Footer -->
        <footer class="main-footer">
            <div class="footer-left">
                <p>&copy; <?php echo date('Y'); ?> HRIS Employee Portal. All rights reserved.</p>
            </div>
            <div class="footer-right">
                <p>Version 1.0.0</p>
            </div>
        </footer>
    </div> <!-- End of main-content -->
</div> <!-- End of wrapper -->

<!-- Base JavaScript -->
<script src="<?php echo BASE_URL; ?>employee/assets/js/main.js"></script>
<script src="<?php echo BASE_URL; ?>employee/assets/js/sidebar.js"></script>
<?php foreach($pageJs as $js): ?>
<script src="<?php echo BASE_URL; ?>employee/assets/js/<?php echo htmlspecialchars($js); ?>.js"></script>
<?php endforeach; ?>
<div id="modal-container" class="modal-container"></div>
<script>
        // Initialize notifications dropdown
        document.addEventListener('DOMContentLoaded', function() {
            const notificationIcon = document.querySelector('.notification-icon');
            const notificationDropdown = document.querySelector('.notification-dropdown');
            
            if(notificationIcon && notificationDropdown) {
                notificationIcon.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('show');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function() {
                    if(notificationDropdown.classList.contains('show')) {
                        notificationDropdown.classList.remove('show');
                    }
                });
                
                // Prevent closing when clicking inside the dropdown
                notificationDropdown.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });
    </script>
</body>
</html>