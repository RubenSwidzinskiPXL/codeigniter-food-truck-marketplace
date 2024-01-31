<?php
    $data = isset($data) ? $data : [
        'username' => '',
        'email' => '',
        'password' => '',
        'confirm_password' => ''
    ];
?>


<section class="vh-100" style="background-color: #ededed;">
    <div class="container py-4 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col col-xl-10">
                <div class="card" style="border-radius: 1rem;">
                    <div class="row g-0">
                        <div class="col-md-6 col-lg-5 d-none d-md-block">
                            <img src="<?php echo base_url('foodtruckback.png'); ?>" alt="food truck registration form" class="img-fluid"
                                style="border-radius: 1rem 0 0 1rem; object-fit: cover; height: 100%;" />
                        </div>
                        <div class="col-md-6 col-lg-7 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">
                                <?php echo form_open('foodtruckregister/process'); ?>

                                <div class="d-flex align-items-center mb-3 pb-1">
                                    <img src="<?php echo base_url('logo.png'); ?>" alt="Logo" class="img-fluid me-3" style="height: 120px;">
                                    <h1 class="fw-bold mb-0">FoodTruckWorld</h1>
                                </div>

                                <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Food Truck Owner Registration</h5>

                                <div class="mb-3">
                                    <label for="username" class="form-label">Username: </label>
                                    <input type="text" class="form-control" name="username"
                                        value="<?php echo set_value('username', $data['username']); ?>" required>
                                    <?php echo display_error($validation, 'username'); ?>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email: </label>
                                    <input type="email" class="form-control" name="email"
                                        value="<?php echo set_value('email', $data['email']); ?>" required>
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

                                <div class="pt-1 mb-4">
                                    <button class="btn btn-dark btn-lg btn-block" type="submit">Register as Food Truck Owner</button>
                                </div>

                                <?php echo form_close(); ?>

                                <div class="container">
                                    <p class="mb-2" style="color: #393f81;">Already have an account? <a
                                            href="<?php echo base_url('login'); ?>" style="color: #393f81;">Login here</a></p>
                                            
                                    <p class="mb-2" style="color: #393f81;">Want to register as a regular user? <a
                                            href="<?php echo base_url('register'); ?>" style="color: #393f81;">Register here</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
