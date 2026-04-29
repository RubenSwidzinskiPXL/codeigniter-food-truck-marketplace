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
                <div class="card shadow-sm border-0" style="border-radius: 1rem;">
                    <div class="row g-0">
                        <div class="col-md-6 col-lg-5 d-none d-md-block">
                            <img src="<?php echo base_url('registerback.png'); ?>" alt="Customer account registration for the marketplace demo" class="img-fluid"
                                style="border-radius: 1rem 0 0 1rem; object-fit: cover; height: 100%;" />
                        </div>
                        <div class="col-md-6 col-lg-7 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">
                                <?php echo form_open('register/process'); ?>

                                <div class="d-flex align-items-center mb-3 pb-1">
                                    <img src="<?php echo base_url('logo.png'); ?>" alt="CodeIgniter Food Truck Marketplace logo" class="img-fluid me-3" style="height: 96px;">
                                    <div>
                                        <p class="text-uppercase text-muted small mb-1">Open-source academic demo</p>
                                        <h1 class="fw-bold mb-0 fs-3">CodeIgniter Food Truck Marketplace</h1>
                                    </div>
                                </div>

                                <h2 class="fw-semibold mb-2">Create customer account</h2>
                                <p class="text-muted mb-4">Register a standard customer profile to browse listings, place sample orders, and review the demo experience.</p>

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

                                <input type="hidden" name="role" value="regular">

                                <div class="pt-1 mb-4">
                                    <button class="btn btn-dark btn-lg btn-block w-100" type="submit">Create customer account</button>
                                </div>

                                <?php echo form_close(); ?>

                                <div class="container">
                                    <p class="mb-2 text-muted">Already registered for the demo? <a
                                            href="<?php echo base_url('login'); ?>" class="fw-semibold text-decoration-none">Sign in</a></p>
                                            
                                    <p class="mb-2 text-muted">Building the seller-side test account instead? <a
                                            href="<?php echo base_url('foodtruckregister'); ?>" class="fw-semibold text-decoration-none">Create food truck owner account</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
