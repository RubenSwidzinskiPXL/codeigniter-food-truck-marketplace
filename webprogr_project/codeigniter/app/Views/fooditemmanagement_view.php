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
        width: 100%;
    }
</style>

<div class="container py-5">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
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

                    <div class="col-md-3 meal-info">
                        <h4><a href="<?= base_url('meal/' . $meal['meal_id']); ?>"><?= $meal['title']; ?></a></h4>
                        <div class="mt-1 mb-0 text-muted small">
                            <p class="text-truncate mb-4 mb-md-0">
                                <?= $meal['description']; ?>
                            </p>
                        </div>
                        <div class="mb-2 text-muted small">
                            <p class="text-truncate mb-4 mb-md-0">
                                <?= $meal['ingredients']; ?>
                            </p>
                        </div>
                        <p class="text-truncate mb-4 mb-md-0">
                            Reviews TODO
                        </p>
                    </div>

                    <div class="col-md-3 meal-buttons">
                        <div class="d-flex flex-row align-items-center mb-1">
                            <h4 class="mb-1 me-1">$<?= $meal['price']; ?></h4>
                        </div>
                        <div class="d-flex flex-column mt-4">
                            <?php if (canEditMeals($meal)) : ?>
                                <div class="mb-2">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editModal<?= $meal['meal_id']; ?>">
                                        <svg width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                            <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708l-1.585-1.585z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                </div>
                                <div class="mb-2">
                                    <button type="button" class="btn btn-outline-danger" onclick="deleteMeal(<?= $meal['meal_id']; ?>)">
                                            <svg width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>
                                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>
                                            </svg>
                                            Delete
                                    </button>
                                </div>
                                <div class="modal fade" id="editModal<?= $meal['meal_id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $meal['meal_id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-center flex-grow-1" id="editModalLabel<?= $meal['meal_id']; ?>">EDIT</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="<?= base_url('meals/edit/' . $meal['meal_id']); ?>" method="post" enctype="multipart/form-data">  
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="edit-title">Title:</label>
                                                            <input type="text" name="edit-title" id="edit-title" value="<?= $meal['title']; ?>">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="edit-description">Description:</label>
                                                            <textarea name="edit-description" id="edit-description"><?= $meal['description']; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label for="edit-ingredients">Ingredients:</label>
                                                            <textarea name="edit-ingredients" id="edit-ingredients"><?= $meal['ingredients']; ?></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label for="edit-price">Price:</label>
                                                            <input type="number" name="edit-price" id="edit-price" value="<?= $meal['price']; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <label for="media-edit[]" class="form-label">Media (up to 8):</label>
                                                            <input type="file" class="form-control" id="media-edit" name="media-edit[]" multiple>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="mb-2">
                                    <a href="<?= base_url('order/addtobasket/' . $meal['meal_id']); ?>" class="btn btn-primary btn-lg">Add to basket</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php else : ?>
        <p>No meals found.</p>
    <?php endif; ?>
    <?php 
        function canCreateMeals() {
            $userId = session()->get('user_id');
            $foodTruckModel = new \App\Models\FoodTruckModel();
            $foodTruck = $foodTruckModel->where('user_id', $userId)->first();
    
            if (empty($foodTruck)) {
                return false;
            }
            return true;
        }
    ?>
    <?php if (canCreateMeals()) : ?>
        <a href="<?= base_url('meals/create'); ?>" class="btn btn-primary">Create A Meal</a>
    <?php endif; ?>

    <script>
        function editMeal(mealId) {
            var editModal = new bootstrap.Modal(document.getElementById('editModal' + mealId));
            editModal.show();
        }
        function deleteMeal(mealId) {
            if (confirm('Are you sure you want to delete this meal?')) {
                window.location.href = '<?= base_url('meals/delete/'); ?>' + mealId;
            }
        }
    </script>
</div>
