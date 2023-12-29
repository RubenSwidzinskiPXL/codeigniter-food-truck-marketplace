<!-- meal.php -->

<div class="container py-5">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($meal)) : ?>
        <div class="meal">
            <div class="row">
                <div class="col-md-6 meal-media">
                    <div class="bg-image hover-zoom ripple rounded ripple-surface">
                        <?php
                        $mealMedia = json_decode($meal['media']);
                        if (!empty($mealMedia)) :
                        ?>
                            <div id="meal-carousel-<?= $meal['meal_id']; ?>" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($mealMedia as $index => $media) : ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : ''; ?>">
                                            <div class="d-flex justify-content-center align-items-center" style="height: 270px; border: 1px solid #ccc;">
                                                <?php if ($media !== null) : ?>
                                                    <?php if (strpos($media, 'mp4') !== false) : ?>
                                                        <video controls style="max-width: 440px; max-height: 270px;">
                                                            <source src="<?= base_url($media); ?>" type="video/mp4">
                                                        </video>
                                                    <?php else : ?>
                                                        <img src="<?= base_url($media); ?>" alt="" style="max-width: 480px; max-height: 270px;">
                                                    <?php endif; ?>
                                                <?php else : ?>
                                                    <p>No media available.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#meal-carousel-<?= $meal['meal_id']; ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(1);"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#meal-carousel-<?= $meal['meal_id']; ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(1);"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        <?php else : ?>
                            <p>No media available.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-6 meal-info">
                    <h2><?= $meal['title']; ?></h2>
                    <p>Description: <?= $meal['description']; ?></p>
                    <p>Ingredients: <?= $meal['ingredients']; ?></p>
                    <p>Price: $<?= $meal['price']; ?></p>
                </div>
            </div>
        </div>

        <div class="reviews-section mt-4">
            <h3>Reviews</h3>
            <?php 
            $reviewModel = new \App\Models\ReviewModel();
            $reviews = $reviewModel->where('meal_id', $meal['meal_id'])->findAll();

            if (!empty($reviews)) : ?>
                <div class="row">
                    <?php foreach ($reviews as $review) : ?>
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="card">
                                <div class="card-body py-4 mt-2">
                                    <?php 
                                    $userModel = new \App\Models\UserModel();
                                    $user = $userModel->find($review['user_id']);
                                    $username = $user ? $user['username'] : 'Unknown User';
                                    ?>
                                    <h5 class="font-weight-bold"><?= $username; ?></h5>
                                    <ul class="list-unstyled d-flex justify-content-center">
                                        <?php for ($i = 1; $i <= 5; $i++) : ?>
                                            <li>
                                                <?php if ($i <= (int)$review['rating']) : ?>
                                                    <svg width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                                    </svg>
                                                <?php else : ?>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star" viewBox="0 0 16 16">
                                                        <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.522-3.356c.33-.314.16-.888-.282-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.565.565 0 0 0-.163-.505L1.71 6.745l4.052-.576a.525.525 0 0 0 .393-.288L8 2.223l1.847 3.658a.525.525 0 0 0 .393.288l4.052.575-2.906 2.77a.565.565 0 0 0-.163.506l.694 3.957-3.686-1.894a.503.503 0 0 0-.461 0z"/>
                                                    </svg>
                                                <?php endif; ?>
                                            </li>
                                        <?php endfor; ?>
                                    </ul>
                                    <p class="mb-2">
                                        <i class="fas fa-quote-left pe-2"></i><?= $review['review']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p>No reviews available for this meal.</p>
            <?php endif; ?>
        </div>


        <?php
            function isEligible($mealId) {
                // Get all the orders the user has made and have status ready
                $orderModel = new \App\Models\OrderModel();
                $orders = $orderModel->where('user_id', session()->get('user_id'))
                    ->where('status', 'ready')
                    ->findAll();

                // Put all the meals in a list from the orders
                $orderedMeals = [];
                foreach ($orders as $order) {
                    $mealItems = $order['meal_items'];
                    $mealItems = json_decode($mealItems, true);
                    foreach($mealItems as $item) {
                        $meaitemId = $item['meal_id'];
                        $orderedMeals[] = $meaitemId;                        
                    }                    
                }

                // Delete duplicates
                $orderedMeals = array_unique($orderedMeals);

                // Check if the user already made a review for this meal
                $reviewModel = new \App\Models\ReviewModel();
                $hasReviewed = $reviewModel->where('user_id', session()->get('user_id'))
                    ->where('meal_id', $mealId)
                    ->countAllResults() > 0;

                return !$hasReviewed && in_array($mealId, $orderedMeals);
            }
            ?>

        <?php if (session()->get('role') == 'regular') : ?>
            <?php $eligibleMeals = isEligible($meal['meal_id']); ?>
            <?php if (!empty($eligibleMeals)) : ?>
                <div class="add-review-form mt-4">
                    <h3>Add Your Review</h3>
                    <form action="<?= base_url('review/add/' . $meal['meal_id']); ?>" method="post">
                        <label for="rating">Rating:</label>
                        <select name="rating" id="rating" class="form-select">
                            <option value="1">1 star</option>
                            <option value="2">2 stars</option>
                            <option value="3">3 stars</option>
                            <option value="4">4 stars</option>
                            <option value="5">5 stars</option>
                        </select>
                        <label for="review">Review:</label>
                        <textarea name="review" id="review" rows="3" class="form-control"></textarea>
                        <button type="submit" class="btn btn-primary mt-2">Submit Review</button>
                    </form>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    <?php else : ?>
        <p>No meal found.</p>
    <?php endif; ?>
</div>
