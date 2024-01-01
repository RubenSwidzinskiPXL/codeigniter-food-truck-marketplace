<main class="container mt-5">
    <?php if (isset($success)) : ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <h1 class="mb-4">Welcome to your Food Truck Dashboard</h1>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View My Food Truck Page</h5>
                    <p class="card-text">Check and manage your food truck details.</p>
                    <a href="<?= base_url('foodtruck/view'); ?>" class="btn btn-primary">Go to My Food Truck Page</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View My Food Truck Meals</h5>
                    <p class="card-text">Explore and manage your food truck meals.</p>
                    <a href="<?= base_url('foodtruck/viewMeals'); ?>" class="btn btn-primary">Go to My Food Truck Meals</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View My Food Truck Orders</h5>
                    <p class="card-text">Review and handle your food truck orders.</p>
                    <a href="<?= base_url('order/viewOrders'); ?>" class="btn btn-primary">Go to My Food Truck Orders</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Chat Overview</h5>
                    <p class="card-text">View and manage customer messages.</p>
                    <?php $userId = session()->get('user_id'); ?>
                    <a href="/chatoverview" class="btn btn-primary">Open Chat Overview</a>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View My Food Truck Statistics</h5>
                    <p class="card-text">Analyze statistics related to your food truck.</p>
                    <a href="<?= base_url('statistics'); ?>" class="btn btn-primary">Go to My Food Truck Statistics</a>
                </div>
            </div>
        </div>
    </div>
</main>