<div class="container">
    <h2>Food Truck Owner Registration</h2>
    
    <?php
    $data = isset($data) ? $data : [
        'username' => '',
        'email' => '',
        'password' => '',
        'confirm_password' => ''
    ];
    ?>

    <?php echo form_open('foodtruck/register/process'); ?>
    
    <div class="mb-3">
        <label for="username" class="form-label">Username: </label>
        <input type="text" class="form-control" name="username" value="<?php echo set_value('username', $data['username']); ?>" required>
        <?php echo display_error($validation, 'username'); ?>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email: </label>
        <input type="email" class="form-control" name="email" value="<?php echo set_value('email', $data['email']); ?>" required>
        <?php echo display_error($validation, 'email'); ?>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password: </label>
        <input type="password" class="form-control" name="password" required>
        <?php echo display_error($validation, 'password'); ?>
    </div>
    
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password: </label>
        <input type="password" class="form-control" name="confirm_password" required>
        <?php echo display_error($validation, 'confirm_password'); ?>
    </div>
    
    <input type="hidden" name="role" value="food_truck_owner">

    <button type="submit" class="btn btn-primary">Register as Food Truck Owner</button>
    
    <?php echo form_close(); ?>
    
    <p>Already have an account? <a href="<?php echo base_url('login'); ?>">Login here</a></p>
    
</div>
