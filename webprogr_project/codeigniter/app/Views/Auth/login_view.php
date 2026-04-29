<section class="vh-100" style="background-color: #ededed;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col col-xl-10">
                <div class="card shadow-sm border-0" style="border-radius: 1rem;">
                    <div class="row g-0">
                        <div class="col-md-6 col-lg-5 d-none d-md-block">
                            <img src="<?php echo base_url('loginback.png'); ?>"
                                alt="Students browsing a food truck marketplace demo" class="img-fluid" style="border-radius: 1rem 0 0 1rem; object-fit: cover; height: 100%;" />

                        </div>
                        <div class="col-md-6 col-lg-7 d-flex align-items-center">
                            <div class="card-body p-4 p-lg-5 text-black">
                                <?php echo form_open('login/process'); ?>

                                <div class="d-flex align-items-center mb-3 pb-1">
                                    <img src="<?php echo base_url('logo.png'); ?>" alt="CodeIgniter Food Truck Marketplace logo" class="img-fluid me-3" style="height: 96px;">
                                    <div>
                                        <p class="text-uppercase text-muted small mb-1">Open-source academic demo</p>
                                        <h1 class="fw-bold mb-0 fs-3">CodeIgniter Food Truck Marketplace</h1>
                                    </div>
                                </div>

                                <h2 class="fw-semibold mb-2">Sign in to the demo</h2>
                                <p class="text-muted mb-4">Use your existing account to explore the customer and food truck owner flows in this course project.</p>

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
                                    <button class="btn btn-dark btn-lg btn-block w-100" type="submit">Sign in</button>
                                </div>

                                <?php if (isset($error)) : ?>
                                    <div class="alert alert-danger" role="alert">
                                        <?php echo $error; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="container">
                                    <p class="mb-2 text-muted">Need a buyer profile for the demo? <a
                                            href="<?php echo base_url('register'); ?>" class="fw-semibold text-decoration-none">Create customer account</a></p>

                                    <p class="mb-2 text-muted">Testing the vendor side? <a
                                            href="<?php echo base_url('foodtruckregister'); ?>" class="fw-semibold text-decoration-none">Create food truck owner account</a></p>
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
