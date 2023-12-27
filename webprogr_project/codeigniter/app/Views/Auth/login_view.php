<div class="container">
    <h2>User Login</h2>
    
    <?php echo form_open('login/process'); ?>

    <div class="mb-3">
        <label for="username" class="form-label">Username: </label>
        <input type="username" class="form-control" name="username" required>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password: </label>
        <input type="password" class="form-control" name="password" required>
    </div>
    
    <button type="submit" class="btn btn-primary">Login</button>
    
    <?php echo form_close(); ?>
    
    <p>Don't have an account? <a href="<?php echo base_url('register'); ?>">Register here</a></p>
    
</div>