<div class="container mt-4">
    <script>
         function showReviewModal() {
            $('#reviewModal').modal('show');
        }
        function confirmReadyStatus() {
            var selectedStatus = document.getElementsByName('new_status')[0].value;

            if (selectedStatus === 'Ready') {
                return confirm("Are you sure you want to set this order to 'Ready'? This action is final and cannot be reverted.");
            }

            return true;
        }
    </script>
    <h2>Orders:</h2>
    <hr>
    <?php function isFoodTruckOwner(){
        $foodTruckModel = new \App\Models\FoodTruckModel();
        $foodTruck = $foodTruckModel->where('user_id', session()->get('user_id'))->first();
        if($foodTruck){
            return true;
        }
        return false;
    } ?>
    <?php if (!empty($orders)) : ?>
        <div class="table-responsive" style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Ordered by</th>
                    <th scope="col">Total Amount</th>
                    <th scope="col">Status</th>
                    <th scope="col">Order Date</th>
                    <th scope="col">Meal Items</th>
                    <?php if (isFoodTruckOwner()) : ?>
                        <th scope="col">Change Status</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order) : ?>
                    <tr>
                        <th scope="row"><?= $order['id']; ?></th>
                        <?php
                        $userModel = new \App\Models\UserModel();
                        $user = $userModel->find($order['user_id']);
                        ?>
                        <td><?= $user['username']; ?></td>
                        <td>$<?= $order['total_amount']; ?></td>
                        <td><?= $order['status']; ?></td>
                        <td><?= $order['order_date']; ?></td>
                        <td>
                            <?php
                            $mealItems = json_decode($order['meal_items'], true);
                            if (!empty($mealItems)) {
                                echo '<ul>';
                                foreach ($mealItems as $item) {
                                    $mealModel = new \App\Models\MealModel();
                                    $meal = $mealModel->find($item['meal_id']);
                                    echo '<li>' . $item['quantity'] . ' x ' . $meal['title'] . '</li>';
                                }
                                echo '</ul>';
                            } else {
                                echo 'No meal items.';
                            }
                            ?>
                        </td>
                        <?php if (isFoodTruckOwner() && $order['status'] !== 'Ready') : ?>
                            <td>
                                <form action="<?= base_url('order/updateStatus/' . $order['id']); ?>" method="post"
                                    onsubmit="return confirmReadyStatus();">
                                    <select name="new_status" class="form-select">
                                        <option value="Pending" <?= ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>                                    
                                        <option value="Preparing" <?= ($order['status'] == 'Preparing') ? 'selected' : ''; ?>>Preparing</option>
                                        <option value="Ready" <?= ($order['status'] == 'Ready') ? 'selected' : ''; ?>>Ready</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                </form>
                            </td>
                        <?php endif; ?>
                        <td>
                            <?php if ($order['status'] == 'Ready' && !empty($mealItems) && session()->get('role') == 'regular') : ?>
                                <a href="<?= base_url('placeReview/' . $order["id"]); ?>" class="btn btn-primary">Leave a review</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>No orders available.</p>
    <?php endif; ?>
</div>