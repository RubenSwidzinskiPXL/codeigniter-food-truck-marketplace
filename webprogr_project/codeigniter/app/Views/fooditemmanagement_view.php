<style>
    .wrapper div {
        margin-bottom: 5px;
    }

    .meal {
        display: flex;
        justify-content: space-between;
    }

    .meal-info {
        width: 200px;
    }

    .meal-media {
        border-left: 1px solid #ccc;
        padding-left: 5px;
        display: flex;
        max-height: 200px;
    }

    .meal-media img,
    .meal-media video {
        margin-right: 10px; /* Add some margin between photos and videos */
        max-width: 100%;
        height: auto;
    }

    .meal-buttons {
        width: 10%;
        flex-direction: column;
        justify-content: space-between;
        padding-left: 5px;
    }
</style>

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

<div class="container">
    <h2>My Food Truck Meals</h2>
    <?php if (!empty($meals)) : ?>
        <?php foreach ($meals as $meal) : ?>
            <div class="meal">
                <div class="meal-info">
                    <h4>Title:</h4>
                    <p><?= $meal['title']; ?></p>

                    <h4>Description:</h4>
                    <p><?= $meal['description']; ?></p>

                    <h4>Ingredients:</h4>
                    <p><?= $meal['ingredients']; ?></p>

                    <h4>Price:</h4>
                    <p><?= $meal['price']; ?></p>
                </div>

                <div class="meal-media">
                    <h4>Photos:</h4>
                    <?php
                    $mealMedia = json_decode($meal['media']);
                    if (!empty($mealMedia->photos)) :
                        foreach ($mealMedia->photos as $photo) :
                    ?>
                            <img src="<?= base_url($photo); ?>" alt="<?= $meal['title']; ?>" class="default-media">
                    <?php
                        endforeach;
                    else :
                        echo "No photos available.";
                    endif;
                    ?>

                    <h4>Videos:</h4>
                    <?php
                    if (!empty($mealMedia->videos)) :
                        foreach ($mealMedia->videos as $video) :
                    ?>
                            <video src="<?= base_url($video); ?>" alt="<?= $meal['title']; ?>" width="200" controls></video>
                    <?php
                        endforeach;
                    else :
                        echo "No videos available.";
                    endif;
                    ?>
                </div>
                
                <?php if (canEditMeals($meal)) : ?>
                    <div class="meal-buttons">
                        <button class="btn btn-primary" onclick="editMeal(<?= $meal['meal_id']; ?>)">Edit Meal</button>
                        <a href="<?= base_url('meals/delete/' . $meal['meal_id']); ?>" class="btn btn-danger">Delete Meal</a>

                        <form id="edit-meal-form-<?= $meal['meal_id']; ?>" action="<?= base_url('meals/edit/' . $meal['meal_id']); ?>" method="post" enctype="multipart/form-data" style="display: none;">
                            <div class="wrapper">
                                <label for="edited_title">Title:</label>
                                <input type="text" name="edited_title" value="<?= $meal['title']; ?>" required>

                                <label for="edited_description">Description:</label>
                                <input type="text" name="edited_description" value="<?= $meal['description']; ?>" required>

                                <label for="edited_ingredients">Ingredients:</label>
                                <input type="text" name="edited_ingredients" value="<?= $meal['ingredients']; ?>" required>

                                <label for="edited_price">Price:</label>
                                <input type="text" name="edited_price" value="<?= $meal['price']; ?>" required>

                                <label for="edited_photos">Photos:</label>
                                <input type="file" name="edit_photo" multiple>

                                <label for="edited_videos">Videos:</label>
                                <input type="file" name="edit_video" multiple>

                                <button type="submit">Update Meal</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
                <?php if (!canEditMeals($meal)) : ?>
                    <div class="meal-buttons">
                        <a href="<?= base_url('order/addtobasket/' . $meal['meal_id']); ?>" class="btn btn-primary">Order Meal</a>
                    </div>
                <?php endif; ?>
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
            $('[id^="edit-meal-form"]').hide();

            // Show the selected edit form
            $('#edit-meal-form-' + mealId).show();
        }
    </script>
</div>
