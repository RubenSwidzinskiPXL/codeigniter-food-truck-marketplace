<?php
    $foodtruckModel = new \App\Models\FoodTruckModel();
    $userId = session()->get('user_id');
    $foodtruck = $foodtruckModel->where('user_id', $userId)->find();
?>

<main class="container py-5">
    <section class="surface-card p-4 p-lg-5 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <p class="text-uppercase fw-semibold text-muted mb-2">CodeIgniter Food Truck Marketplace</p>
                <h1 class="display-6 mb-3">Statistics for <?= esc($foodtruck[0]['name']); ?></h1>
                <p class="lead mb-3">
                    Review the existing order and revenue output for your truck in a clearer summary layout that matches the rest of the owner-facing demo pages.
                </p>
                <p class="text-muted mb-0">
                    The figures below remain tied to the current application data and are presented as a lightweight academic-demo performance overview.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="surface-card h-100 p-4 border">
                    <h2 class="h5 mb-3">Summary Focus</h2>
                    <p class="mb-0 text-muted">
                        This page highlights headline activity and preserves the existing per-meal order totals without changing the underlying calculations.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4">
        <div class="col-12 col-md-6">
            <div class="surface-card h-100 p-4 p-lg-5">
                <p class="text-uppercase fw-semibold text-muted mb-2">Key metric</p>
                <h2 class="h4 mb-2">Total Orders</h2>
                <p class="display-6 mb-0"><?= esc($orderCount); ?></p>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="surface-card h-100 p-4 p-lg-5">
                <p class="text-uppercase fw-semibold text-muted mb-2">Key metric</p>
                <h2 class="h4 mb-2">Total Revenue</h2>
                <p class="display-6 mb-0">$<?= esc($revenue); ?></p>
            </div>
        </div>

        <div class="col-12">
            <div class="surface-card p-4 p-lg-5">
                <p class="text-uppercase fw-semibold text-muted mb-2">Menu performance</p>
                <h2 class="h3 mb-3">Meals and order count</h2>
                <p class="text-muted mb-4">
                    Each line below keeps the current data output intact while grouping the meal-level demand in the shared card language used across the demo.
                </p>
                <ul class="mb-0">
                    <?php
                        $mealModel = new \App\Models\MealModel();
                        $meals = $mealModel->where('food_truck_id', $foodtruck[0]['id'])->findAll();
                        foreach ($meals as $meal) {
                            $orderModel = new \App\Models\OrderModel();
                            $ordersfromft = $orderModel->where('foodtruck_id', $foodtruck[0]['id'])->findAll();

                            $count = 0;

                            foreach ($ordersfromft as $order) {
                                $mealItems = json_decode($order['meal_items'], true);

                                foreach ($mealItems as $mealItem) {
                                    if ($mealItem['meal_id'] == $meal['meal_id']) {
                                        $count++;
                                    }
                                }
                            }

                            echo '<li>' . esc($meal['title']) . ' was ordered ' . esc($count) . ' times.</li>';
                        }
                    ?>
                </ul>
            </div>
        </div>
    </section>
</main>
