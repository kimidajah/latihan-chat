<div class="auth-container">
    <div class="auth-header">
        <h2>Welcome Back</h2>
        <p class="text-muted">Sign in to continue to your account</p>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php echo form_open('auth/login', ['class' => 'needs-validation', 'novalidate' => '']); ?>
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control <?php echo form_error('username') ? 'is-invalid' : ''; ?>" 
                   id="username" name="username" value="<?php echo set_value('username'); ?>" required>
            <div class="invalid-feedback">
                <?php echo form_error('username') ?: 'Please enter your username'; ?>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control <?php echo form_error('password') ? 'is-invalid' : ''; ?>" 
                   id="password" name="password" required>
            <div class="invalid-feedback">
                <?php echo form_error('password') ?: 'Please enter your password'; ?>
            </div>
        </div>
        
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary">Sign In</button>
        </div>
    <?php echo form_close(); ?>
    
    <div class="auth-footer mt-3">
        Don't have an account? <a href="<?php echo site_url('auth/register'); ?>">Sign up</a>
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
                
                form.classList.add('was-validated')
            }, false)
        })
})()
</script>
