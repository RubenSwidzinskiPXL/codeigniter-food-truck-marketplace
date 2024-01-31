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

                        <div>

                            <h4>Meals and Order Count:</h4>
                            <ul>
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

                                        echo "<li>{$meal['title']} was ordered {$count} times.</li>";
                                    }
                                ?>
                            </ul>
                        </div>

                        

                </div>
            </div>
        </div>
    </div>
</section>