<!-- Include Bootstrap CSS and JS files in your project -->

<style>
    .meal {
        margin-bottom: 20px;
        border: 1px solid #ccc;
        padding: 15px;
    }

    .meal-info {
        max-width: 200px;
    }

    .meal-media img,
    .meal-media video {
        max-width: 100%;
        height: auto;
        margin-bottom: 10px;
    }

    .meal-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
    }

    .meal-buttons button,
    .meal-buttons a {
        width: 48%;
    }
</style>

<div class="container py-5">
    <h2 class="mb-4">My Food Truck Meals</h2>
    <?php
function canEditMeals($meal)
{
    $userId = session()->get('user_id');
    $foodTruckModel = new \App\Models\FoodTruckModel();
    $foodTruck = $foodTruckModel->where('user_id', $userId)->first();

    if (empty($foodTruck)) {
        return false;
    }
    if ($foodTruck['id'] != $meal['food_truck_id']) {
        return false;
    }
    return true;
}
?>
    <?php if (!empty($meals)) : ?>
        <?php foreach ($meals as $meal) : ?>
            <div class="meal">
                <div class="row">
                    <div class="col-md-3 meal-info">
                        <h4>Title:</h4>
                        <p><?= $meal['title']; ?></p>

                        <h4>Description:</h4>
                        <p><?= $meal['description']; ?></p>

                        <h4>Ingredients:</h4>
                        <p><?= $meal['ingredients']; ?></p>

                        <h4>Price:</h4>
                        <p><?= $meal['price']; ?></p>
                    </div>

                    <div class="col-md-6 meal-media">
                        <h4>Media:</h4>
                        <?php
                        $mealMedia = json_decode($meal['media']);
                        if (!empty($mealMedia->photos) || !empty($mealMedia->videos)) :
                        ?>
                            <div id="carousel<?= $meal['meal_id']; ?>" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php if (!empty($mealMedia->photos)) : ?>
                                        <?php foreach ($mealMedia->photos as $index => $photo) : ?>
                                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                                <img src="<?= base_url($photo); ?>" class="d-block w-100" alt="<?= $meal['title']; ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                    <?php if (!empty($mealMedia->videos)) : ?>
                                        <?php foreach ($mealMedia->videos as $index => $video) : ?>
                                            <div class="carousel-item <?= $index === 0 && empty($mealMedia->photos) ? 'active' : '' ?>">
                                                <video controls>
                                                    <source src="<?= base_url($video); ?>" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?= $meal['meal_id']; ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel<?= $meal['meal_id']; ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        <?php else : ?>
                            <p>No media available.</p>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-3 meal-buttons">
                        <?php if (canEditMeals($meal)) : ?>
                            <button class="btn btn-primary" onclick="editMeal(<?= $meal['meal_id']; ?>)">Edit Meal</button>
                            <a href="<?= base_url('meals/delete/' . $meal['meal_id']); ?>" class="btn btn-danger">Delete Meal</a>

                            <form id="edit-meal-form-<?= $meal['meal_id']; ?>" action="<?= base_url('meals/edit/' . $meal['meal_id']); ?>" method="post" enctype="multipart/form-data" class="d-none">
                                <h4>Edit Meal:</h4>
                                <label for="edit-title">Title:</label>
                                <input type="text" name="edit-title" id="edit-title" value="<?= $meal['title']; ?>">

                                <label for="edit-description">Description:</label>
                                <textarea name="edit-description" id="edit-description"><?= $meal['description']; ?></textarea>

                                <label for="edit-ingredients">Ingredients:</label>
                                <textarea name="edit-ingredients" id="edit-ingredients"><?= $meal['ingredients']; ?></textarea>

                                <label for="edit-price">Price:</label>
                                <input type="number" name="edit-price" id="edit-price" value="<?= $meal['price']; ?>">

                                <label for="edit-media">Media:</label>
                                <input type="file" name="edit-media" id="edit-media">

                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                </form>
                        <?php else : ?>
                            <a href="<?= base_url('order/addtobasket/' . $meal['meal_id']); ?>" class="btn btn-primary">Order Meal</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php else : ?>
        <p>No meals found.</p>
    <?php endif; ?>

    <a href="<?= base_url('meals/create'); ?>" class="btn btn-primary">Create Meal</a>

    <script>
        function editMeal(mealId) {
            // Hide all edit forms
            $('[id^="edit-meal-form"]').addClass('d-none');

            // Show the selected edit form
            $('#edit-meal-form-' + mealId).removeClass('d-none');
        }
    </script>
</div>