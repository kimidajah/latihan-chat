    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <?php if (isset($current_user)): ?>
    <script>
        // Global variables
        const BASE_URL = '<?php echo base_url(); ?>';
        const CURRENT_USER_ID = <?php echo $current_user['id']; ?>;
        const CURRENT_USERNAME = '<?php echo $current_user['username']; ?>';
        
        // CSRF token for AJAX requests
        const CSRF_TOKEN = '<?php echo $this->security->get_csrf_hash(); ?>';
        
        // Set up AJAX CSRF token
        $.ajaxSetup({
            data: {
                '<?php echo $this->security->get_csrf_token_name(); ?>': CSRF_TOKEN
            }
        });
    </script>
    <?php endif; ?>
    
    <?php if (isset($js_files)): ?>
        <?php foreach ($js_files as $js_file): ?>
            <script src="<?php echo base_url('assets/js/' . $js_file); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
