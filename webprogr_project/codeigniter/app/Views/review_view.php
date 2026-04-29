<div class="container py-5">
    <?php
    $mealIds = [];
    foreach ($mealItems as $item) {
        $mealIds[] = $item['meal_id'];
    }

    $orderedMeals = [];
    $existingReviewAlerts = [];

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
                $existingReviewAlerts[] = [
                    'title' => $meal['title'],
                    'editUrl' => base_url("edit-review/{$existingReview['id']}")
                ];
            } else {
                $orderedMeals[] = $meal;
            }
        }
    }
    ?>

    <section class="surface-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="text-uppercase text-muted small mb-2">After pickup</p>
            <h1 class="section-title h3 mb-2">Leave a Review</h1>
            <p class="text-muted mb-0">Choose an eligible meal from your order history and continue into the existing review flow.</p>
        </div>

        <?php if (!empty($existingReviewAlerts)) : ?>
            <div class="d-flex flex-column gap-3 mb-4">
                <?php foreach ($existingReviewAlerts as $reviewAlert) : ?>
                    <div class="alert alert-warning surface-card mb-0" role="alert">
                        You have already left a review for '<?= esc($reviewAlert['title']); ?>'.
                        <a href="<?= $reviewAlert['editUrl']; ?>">Edit your review</a>.
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($orderedMeals)) : ?>
            <div class="row g-4">
                <?php foreach ($orderedMeals as $meal) : ?>
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="surface-card p-4 h-100">
                            <p class="text-uppercase text-muted small mb-2">Eligible meal</p>
                            <h2 class="h4 mb-3"><?php echo $meal['title']; ?></h2>
                            <p class="text-muted mb-4">Open the meal detail page to leave a rating and written feedback.</p>
                            <a href="<?php echo base_url('meal/' . $meal['meal_id']); ?>" class="btn btn-primary">Leave a review</a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="surface-card p-4 text-center bg-light border">
                <h2 class="h5 mb-2">No meals are waiting for review</h2>
                <p class="text-muted mb-0">Once an eligible order is ready, the matching meals will appear here.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
