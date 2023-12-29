<div class="container mt-4">
    <?php
    $mealIds = [];
    foreach ($mealItems as $item) {
        $mealIds[] = $item['meal_id'];
    }

    $orderedMeals = [];
    $i = 0;

    foreach ($mealIds as $mealId) {
        $i += 1;
        $mealModel = new \App\Models\MealModel();
        $meal = $mealModel->find($mealId);

        $reviewModel = new \App\Models\ReviewModel();
        $hasReviewed = $reviewModel->where('user_id', session()->get('user_id'))
                                   ->where('meal_id', $mealId)
                                   ->countAllResults() > 0;

        if (!$hasReviewed && !in_array($meal, $orderedMeals)) {
            $orderedMeals[] = $meal;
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
