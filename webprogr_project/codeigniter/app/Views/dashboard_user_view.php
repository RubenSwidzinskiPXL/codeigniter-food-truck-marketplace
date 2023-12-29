<main class="container mt-5">
    <?php if (isset($success)) : ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <h1 class="mb-4">Welcome to the User Dashboard</h1>

    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Orders Overview</h5>
                    <p class="card-text">View and manage your order history.</p>
                    <a href="<?= base_url('order/overview'); ?>" class="btn btn-primary">Go to Orders Overview</a>
                </div>
            </div>
        </div>
    </div>
</main>
