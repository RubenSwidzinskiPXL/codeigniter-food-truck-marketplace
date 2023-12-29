<?php
$basketModel = new \App\Models\BasketModel();

$userBasketItems = $basketModel->getUserBasket(session()->get('user_id'));

$totalItems = count($userBasketItems);
?> 

<section class="h-100 h-custom" style="background-color: #eee;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col">
                <div class="card">
                    <div class="card-body p-5">

                        
                        <div class="row" style="width: 100%;">

                            <div class="col-lg-14">
                                <h5 class="mb-3"><a href="/foodtrucks"  class="text-body"><i class="fas fa-long-arrow-alt-left me-2"></i>Continue shopping</a></h5>
                                <hr>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <p class="mb-1">Shopping cart</p>
                                        <p class="mb-0">You have <?= $totalItems; ?> items in your cart</p>
                                    </div>
                                </div>

                                <?php if (!empty($userBasketItems)) : ?>
                                        <?php foreach ($userBasketItems as $item) : ?>
                                                <div class="card mb-3">
                                                        <div class="card-body">
                                                                <div class="d-flex justify-content-between">
                                                                        <div class="d-flex flex-row align-items-center">
                                                                                <div style="width: 200px;">
                                                                                <?php
                                                                                    $mealModel = new \App\Models\MealModel();
                                                                                    $meal = $mealModel->find($item['meal_id']);
                                                                                    $mealMediaArray = json_decode($meal['media'], true); // Note the second argument to decode as an associative array

                                                                                    if (!empty($mealMediaArray)) {
                                                                                        $mediaItem = $mealMediaArray[0];

                                                                                        // Check if $mediaItem is not null before using it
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
                                                                                <div style="width: 50px;">
                                                                                <button type="button" class="btn btn-outline-danger" onclick="confirmDelete('<?= base_url('order/removeFromBasket/' . $item['id']); ?>')">
                                                                                    <svg width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>
                                                                                        <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>
                                                                                    </svg>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                </div>
                                                        </div>
                                                </div>
                                        <?php endforeach; ?>
                                <?php else : ?>
                                        <p>No items in your basket.</p>
                                <?php endif; ?>

                            </div>

                            <div class="col-lg-3">
                                <div class="card bg-primary text-white rounded-3">
                                    <button type="button" class="btn btn-info btn-block btn-lg">
                                        <div class="d-flex justify-content-between">
                                            <a href="<?= base_url('order/checkout'); ?>" class="text-decoration-none text-dark">
                                                <span>Checkout<i class="fas fa-long-arrow-alt-right ms-2"></i></span>
                                            </a>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
