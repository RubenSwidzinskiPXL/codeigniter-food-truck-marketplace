<section class="h-100 h-custom" style="background-color: #eee;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col">
                <div class="card">
                    <div class="card-body p-5">

                        <h2>Checkout</h2>
                        <hr>
                        <?php $mealModel = new \App\Models\MealModel(); ?>


                        <?php if (!empty($basketItems)) : ?>
                            <?php foreach ($basketItems as $item) : ?>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex flex-row align-items-center">
                                                <div style="width: 200px;">
                                                    <?php
                                                    $meal = $mealModel->find($item['meal_id']);
                                                    $mealMediaArray = json_decode($meal['media'], true);

                                                    if (!empty($mealMediaArray)) {
                                                        $mediaItem = $mealMediaArray[0];

                                                        if ($mediaItem !== null) {
                                                            ?>
                                                            <div>
                                                                <img src="<?= base_url($mediaItem); ?>" class="img-fluid rounded-3" alt="Shopping item" style="width: 65px;">
                                                            </div>
                                                            <?php
                                                        } else {
                                                            echo "No media available.";
                                                        }
                                                    } else {
                                                        echo "No media available.";
                                                    }
                                                    ?>
                                                </div>
                                                <div class="ms-3">
                                                    <h5><?= $meal['title']; ?></h5>
                                                    <p class="small mb-0"><?= $meal['description']; ?></p>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-row align-items-center">
                                                <div style="width: 50px;">
                                                    <h5 class="fw-normal mb-0"><?= $item['quantity']; ?></h5>
                                                </div>
                                                <div style="width: 80px;">
                                                    <h5 class="mb-0">$<?= $meal['price']; ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <div class="text-end">
                                <h4>Total: $<?= $total; ?></h4>
                                <hr>
                            </div>

                           <form action="<?= base_url('order/placeOrder'); ?>" method="post" class="float-end">
                                <button type="submit" class="btn btn-primary">Place Order</button>
                            </form>

                        <?php else : ?>
                            <p>No items in your basket.</p>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
