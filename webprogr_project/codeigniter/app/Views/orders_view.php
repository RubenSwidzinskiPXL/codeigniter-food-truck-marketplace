<div class="container mt-4">
    <script>
        function confirmReadyStatus() {
            var selectedStatus = document.getElementsByName('new_status')[0].value;

            if (selectedStatus === 'Ready') {
                return confirm("Are you sure you want to set this order to 'Ready'? This action is final and cannot be reverted.");
            }

            return true;
        }
    </script>

    <?php
    function isFoodTruckOwner()
    {
        $foodTruckModel = new \App\Models\FoodTruckModel();
        $foodTruck = $foodTruckModel->where('user_id', session()->get('user_id'))->first();
        if ($foodTruck) {
            return true;
        }
        return false;
    }
    ?>

    <section class="surface-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
            <div>
                <p class="text-uppercase text-muted mb-2">Ordering flow</p>
                <h1 class="section-title mb-2">Orders Overview</h1>
                <p class="section-lead mb-0">Track placed orders, review basket selections, and manage preparation status from the same shared ordering flow.</p>
            </div>
            <div class="surface-card p-3 text-center">
                <p class="text-uppercase text-muted small mb-1">Orders</p>
                <h2 class="h4 mb-0"><?= !empty($orders) ? count($orders) : 0; ?></h2>
            </div>
        </div>

        <?php if (!empty($orders)) : ?>
            <div class="row g-4">
                <?php foreach ($orders as $order) : ?>
                    <?php
                    $userModel = new \App\Models\UserModel();
                    $user = $userModel->find($order['user_id']);
                    $mealItems = json_decode($order['meal_items'], true);
                    ?>
                    <div class="col-12">
                        <div class="surface-card p-4">
                            <div class="row g-4 align-items-start">
                                <div class="col-lg-4">
                                    <p class="text-uppercase text-muted small mb-2">Order #<?= $order['id']; ?></p>
                                    <h2 class="h4 mb-3"><?= $user['username']; ?></h2>
                                    <div class="d-flex flex-column gap-2">
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Total amount</span>
                                            <strong>$<?= number_format($order['total_amount'], 2); ?></strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Status</span>
                                            <strong><?= $order['status']; ?></strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <span class="text-muted">Order date</span>
                                            <strong class="text-end"><?= $order['order_date']; ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <p class="text-uppercase text-muted small mb-2">Meal items</p>
                                    <?php if (!empty($mealItems)) : ?>
                                        <ul class="list-group">
                                            <?php foreach ($mealItems as $item) : ?>
                                                <?php
                                                $mealModel = new \App\Models\MealModel();
                                                $meal = $mealModel->find($item['meal_id']);
                                                ?>
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    <span><?= $meal['title']; ?></span>
                                                    <span class="badge bg-secondary rounded-pill"><?= $item['quantity']; ?>x</span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else : ?>
                                        <p class="mb-0 text-muted">No meal items.</p>
                                    <?php endif; ?>
                                </div>

                                <div class="col-lg-4">
                                    <?php if (isFoodTruckOwner() && $order['status'] !== 'Ready') : ?>
                                        <div class="surface-card p-3 mb-3">
                                            <p class="text-uppercase text-muted small mb-2">Change status</p>
                                            <form action="<?= base_url('order/updateStatus/' . $order['id']); ?>" method="post" onsubmit="return confirmReadyStatus();">
                                                <div class="mb-3">
                                                    <select name="new_status" class="form-select">
                                                        <option value="Pending" <?= ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                        <option value="Preparing" <?= ($order['status'] == 'Preparing') ? 'selected' : ''; ?>>Preparing</option>
                                                        <option value="Ready" <?= ($order['status'] == 'Ready') ? 'selected' : ''; ?>>Ready</option>
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Update Status</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($order['status'] == 'Ready' && !empty($mealItems) && session()->get('role') == 'regular') : ?>
                                        <div class="surface-card p-3">
                                            <p class="text-uppercase text-muted small mb-2">Next step</p>
                                            <a href="<?= base_url('placeReview/' . $order["id"]); ?>" class="btn btn-primary">Leave a review</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="surface-card p-4 text-center">
                <h2 class="h5 mb-2">No orders available.</h2>
                <p class="text-muted mb-0">Place an order from the marketplace to see it appear here.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
