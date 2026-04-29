<main class="container py-5">
    <?php if (isset($success)) : ?>
        <div class="alert alert-success surface-card mb-4" role="status">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <section class="surface-card p-4 p-lg-5 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <p class="text-uppercase fw-semibold text-muted mb-2">CodeIgniter Food Truck Marketplace</p>
                <h1 class="display-6 mb-3">Customer Dashboard</h1>
                <p class="lead mb-3">
                    Review the core customer journey for the marketplace demo, with quick access to your order history and a clearer account overview surface.
                </p>
                <p class="text-muted mb-0">
                    This page is intentionally framed as an academic showcase of the customer account area rather than a production-ready self-service portal.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="surface-card h-100 p-4 border">
                    <h2 class="h5 mb-3">Demo Focus</h2>
                    <p class="mb-0 text-muted">
                        The customer dashboard highlights the essential account touchpoints: recent activity, order access, and the simplified buyer-side experience.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="surface-card h-100 p-4 p-lg-5">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-3">
                    <div>
                        <p class="text-uppercase fw-semibold text-muted mb-2">Account surface</p>
                        <h2 class="h3 mb-2">Orders Overview</h2>
                        <p class="mb-0 text-muted">
                            Open the existing order overview to review order history and continue the customer purchase flow in the current demo implementation.
                        </p>
                    </div>
                    <span class="badge bg-light text-dark border">Primary action</span>
                </div>
                <a href="<?= base_url('order/overview'); ?>" class="btn btn-primary">
                    Go to Orders Overview
                </a>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="surface-card h-100 p-4 p-lg-5">
                <h2 class="h4 mb-3">What this dashboard demonstrates</h2>
                <ul class="mb-0 text-muted">
                    <li>A cleaner, card-based customer account layout.</li>
                    <li>Clearer academic-demo framing for reviewers and instructors.</li>
                    <li>Preserved navigation into the existing order overview flow.</li>
                </ul>
            </div>
        </div>
    </section>
</main>
