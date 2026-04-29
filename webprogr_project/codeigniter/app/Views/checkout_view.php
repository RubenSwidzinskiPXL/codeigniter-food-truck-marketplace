<?php $mealModel = new \App\Models\MealModel(); ?>

<section class="surface-card p-4 p-lg-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted mb-2">Ordering flow</p>
            <h1 class="section-title mb-2">Checkout</h1>
            <p class="section-lead mb-0">Confirm basket contents and place the order when everything looks right.</p>
        </div>
        <a href="<?= base_url('foodtrucks'); ?>" class="btn btn-outline-secondary">Continue shopping</a>
    </div>

    <?php if (!empty($basketItems)) : ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <?php foreach ($basketItems as $item) : ?>
                    <?php
                    $meal = $mealModel->find($item['meal_id']);
                    $mealMediaArray = json_decode($meal['media'], true);
                    $lineTotal = $item['quantity'] * $meal['price'];
                    ?>
                    <div class="surface-card p-3 mb-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div style="width: 80px;">
                                    <?php if (!empty($mealMediaArray) && $mealMediaArray[0] !== null) : ?>
                                        <img src="<?= base_url($mealMediaArray[0]); ?>" class="img-fluid rounded-3" alt="Shopping item" style="width: 80px; height: 80px; object-fit: cover;">
                                    <?php else : ?>
                                        <div class="border rounded-3 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 80px;">No media</div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h5 class="mb-1"><?= $meal['title']; ?></h5>
                                    <p class="text-muted mb-2"><?= $meal['description']; ?></p>
                                    <p class="mb-0 small text-muted">Quantity: <?= $item['quantity']; ?> - Unit price: $<?= number_format($meal['price'], 2); ?></p>
                                </div>
                            </div>
                            <div class="text-md-end">
                                <p class="text-uppercase text-muted small mb-1">Line total</p>
                                <h5 class="mb-0">$<?= number_format($lineTotal, 2); ?></h5>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="col-lg-4">
                <div class="surface-card p-4 h-100">
                    <h2 class="h5 mb-3">Order summary</h2>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total due</span>
                        <strong>$<?= number_format($total, 2); ?></strong>
                    </div>
                    <p class="text-muted small mb-4">Orders are placed immediately with the current seeded marketplace data.</p>

                    <form action="<?= base_url('order/placeOrder'); ?>" method="post" class="d-grid">
                        <button type="submit" class="btn btn-primary">Place Order</button>
                    </form>
                </div>
            </div>
        </div>
    <?php else : ?>
        <div class="surface-card p-4 text-center">
            <h2 class="h5 mb-2">No items in your basket.</h2>
            <p class="text-muted mb-0">Add a meal from the marketplace to continue to checkout.</p>
        </div>
    <?php endif; ?>
</section>
