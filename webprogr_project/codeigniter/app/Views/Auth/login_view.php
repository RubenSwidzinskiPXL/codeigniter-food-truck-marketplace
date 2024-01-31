<section class="vh-100" style="background-color: #ededed;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col col-xl-10">
                <div class="card" style="border-radius: 1rem;">
                    <div class="row g-0">
                        <div class="col-md-6 col-lg-5 d-none d-md-block">
                            <img src="<?php echo base_url('loginback.png'); ?>"
                                alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem; object-fit: cover; height: 100%;" />

                        </div>
                        <div class="col-md-6 col-lg-7 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">
                                <?php echo form_open('login/process'); ?>

                                <div class="d-flex align-items-center mb-3 pb-1">
                                    <img src="<?php echo base_url('logo.png'); ?>" alt="Logo" class="img-fluid me-3" style="height: 120px;">
                                    <h1 class="fw-bold mb-0">FoodTruckWorld</h1>
                                </div>

                                <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Sign into your account</h5>

                                <div class="form-outline mb-4">
                                    <input type="text" id="formm" class="form-control form-control-lg"
                                        name="username" required />
                                    <label class="form-label" for="formm">Username</label>
                                </div>

                                <div class="form-outline mb-4">
                                    <input type="password" id="formm" class="form-control form-control-lg"
                                        name="password" required />
                                    <label class="form-label" for="formm">Password</label>
                                </div>

                                <div class="pt-1 mb-4">
                                    <button class="btn btn-dark btn-lg btn-block" type="submit">Login</button>
                                </div>

                                <?php if (isset($error)) : ?>
                                    <div class="alert alert-danger" role="alert">
                                        <?php echo $error; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="container">
                                    <p class="mb-2" style="color: #393f81;">Don't have an account? <a
                                            href="<?php echo base_url('register'); ?>" style="color: #393f81;">Register here</a></p>

                                    <p class="mb-2" style="color: #393f81;">Owner of a Foodtruck? <a
                                            href="<?php echo base_url('foodtruckregister'); ?>" style="color: #393f81;">Register as Foodtruck here</a></p>
                                </div>

                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
