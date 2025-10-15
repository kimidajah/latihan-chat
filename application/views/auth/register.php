<div class="auth-container">
    <div class="auth-header">
        <h2>Create an Account</h2>
        <p class="text-muted">Join our community today</p>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php echo form_open('auth/register', ['class' => 'needs-validation', 'novalidate' => '']); ?>
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control <?php echo form_error('name') ? 'is-invalid' : ''; ?>" 
                   id="name" name="name" value="<?php echo set_value('name'); ?>" required>
            <div class="invalid-feedback">
                <?php echo form_error('name') ?: 'Please enter your full name'; ?>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control <?php echo form_error('username') ? 'is-invalid' : ''; ?>" 
                   id="username" name="username" value="<?php echo set_value('username'); ?>" required>
            <div class="invalid-feedback">
                <?php echo form_error('username') ?: 'Please choose a username'; ?>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control <?php echo form_error('password') ? 'is-invalid' : ''; ?>" 
                   id="password" name="password" required>
            <div class="invalid-feedback">
                <?php echo form_error('password') ?: 'Please enter a password (min 6 characters)'; ?>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" class="form-control <?php echo form_error('confirm_password') ? 'is-invalid' : ''; ?>" 
                   id="confirm_password" name="confirm_password" required>
            <div class="invalid-feedback">
                <?php echo form_error('confirm_password') ?: 'Please confirm your password'; ?>
            </div>
        </div>
        
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Create Account</button>
        </div>
    <?php echo form_close(); ?>
    
    <div class="auth-footer mt-3">
        Already have an account? <a href="<?php echo site_url('auth/login'); ?>">Sign in</a>
    </div>
</div>

<script>
// Enable form validation with Bootstrap
(function () {
    'use strict'
    
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')
    
    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                
                // Check if passwords match
                const password = document.getElementById('password');
                const confirmPassword = document.getElementById('confirm_password');
                
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity('Passwords do not match');
                    confirmPassword.classList.add('is-invalid');
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    confirmPassword.setCustomValidity('');
                }
                
                form.classList.add('was-validated');
            }, false);
            
            // Re-validate confirm password when typing
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            [password, confirmPassword].forEach(field => {
                field.addEventListener('input', function() {
                    if (password.value !== confirmPassword.value) {
                        confirmPassword.setCustomValidity('Passwords do not match');
                        confirmPassword.classList.add('is-invalid');
                    } else {
                        confirmPassword.setCustomValidity('');
                        confirmPassword.classList.remove('is-invalid');
                    }
                });
            });
        });
})();
</script>
