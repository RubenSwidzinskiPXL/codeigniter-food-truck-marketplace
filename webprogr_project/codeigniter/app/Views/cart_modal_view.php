<?php
$basketModel = new \App\Models\BasketModel();
$mealModel = new \App\Models\MealModel();

$userBasketItems = $basketModel->getUserBasket(session()->get('user_id'));
$totalItems = count($userBasketItems);
$basketTotal = 0;
?>

<section class="surface-card p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted mb-2">Ordering flow</p>
            <h2 class="section-title h3 mb-2">Shopping Basket</h2>
            <p class="section-lead mb-0">Review the meals in your basket before continuing to checkout.</p>
        </div>
        <a href="<?= base_url('foodtrucks'); ?>" class="btn btn-outline-secondary">Continue shopping</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <?php if (!empty($userBasketItems)) : ?>
                <?php foreach ($userBasketItems as $item) : ?>
                    <?php
                    $meal = $mealModel->find($item['meal_id']);
                    $mealMediaArray = json_decode($meal['media'], true);
                    $lineTotal = $item['quantity'] * $meal['price'];
                    $basketTotal += $lineTotal;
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
                            <div class="d-flex flex-md-column align-items-md-end justify-content-between gap-3">
                                <div class="text-md-end">
                                    <p class="text-uppercase text-muted small mb-1">Line total</p>
                                    <h5 class="mb-0">$<?= number_format($lineTotal, 2); ?></h5>
                                </div>
                                <button type="button" class="btn btn-outline-danger" onclick="confirmDelete('<?= base_url('order/removeFromBasket/' . $item['id']); ?>')">
                                    <svg width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>
                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>
                                    </svg>
                                    Remove
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="surface-card p-4 text-center">
                    <h3 class="h5 mb-2">No items in your basket.</h3>
                    <p class="text-muted mb-0">Browse the food trucks to add a meal and continue the ordering flow.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="surface-card p-4 h-100">
                <h3 class="h5 mb-3">Basket summary</h3>
                <div class="d-flex justify-content-between mb-2">
                    <span>Items</span>
                    <strong><?= $totalItems; ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <span>Total</span>
                    <strong>$<?= number_format($basketTotal, 2); ?></strong>
                </div>

                <?php if (!empty($userBasketItems)) : ?>
                    <a href="<?= base_url('order/checkout'); ?>" class="btn btn-primary w-100">Checkout</a>
                <?php else : ?>
                    <button type="button" class="btn btn-primary w-100" disabled>Checkout</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
    function confirmDelete(url) {
        if (confirm('Are you sure you want to remove this item?')) {
            window.location.href = url;
        }
    }
</script>
