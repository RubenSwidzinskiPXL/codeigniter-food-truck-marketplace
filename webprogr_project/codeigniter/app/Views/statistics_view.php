<section class="h-100 h-custom" style="background-color: #eee;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col">
                <div class="card">
                    <div class="card-body p-5">
                        <?php 
                            $foodtruckModel = new \App\Models\FoodTruckModel();
                            $userId = session()->get('user_id');
                            $foodtruck = $foodtruckModel->where('user_id', $userId)->find();
                        ?>
                        <h1 class="mb-3">Statistics for <?= $foodtruck[0]['name']; ?></h1>
                        <hr>

                        <div>
                            <h4>Total Orders: <?= $orderCount; ?></h4>
                        </div>

                        <div>
                            <h4>Total Revenue: $<?= $revenue; ?></h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>