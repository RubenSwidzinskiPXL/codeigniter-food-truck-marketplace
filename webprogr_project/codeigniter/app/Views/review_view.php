<div class="container mt-4">
    <?php
    $mealIds = [];
    foreach ($mealItems as $item) {
        $mealIds[] = $item['meal_id'];
    }

    $orderedMeals = [];

    foreach ($mealIds as $mealId) {
        $mealModel = new \App\Models\MealModel();
        $meal = $mealModel->find($mealId);

        if ($meal && !in_array($meal, $orderedMeals)) {
            $reviewModel = new \App\Models\ReviewModel();
            $userId = session()->get('user_id');
            
            $existingReview = $reviewModel->where('user_id', $userId)
                                           ->where('meal_id', $mealId)
                                           ->first();

            if ($existingReview) {
                echo "<div class='alert alert-warning' role='alert'>You have already left a review for '{$meal['title']}'. <a href='" . base_url("edit-review/{$existingReview['id']}") . "'>Edit your review</a>.</div>";
            } else {
                $orderedMeals[] = $meal;
            }
        }
    }

    foreach ($orderedMeals as $meal) { ?>
        <div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title"><?php echo $meal['title']; ?></h5>
                <a href="<?php echo base_url('meal/' . $meal['meal_id']); ?>" class="btn btn-primary">Leave a review</a>
            </div>
        </div>
    <?php } ?>
</div>
