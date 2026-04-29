<style>
    .owner-meals {
        display: grid;
        gap: 1.5rem;
    }

    .owner-meals__header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 1rem;
        align-items: end;
        padding: 1.5rem;
        border-radius: 1.5rem;
        border: 1px solid rgba(31, 41, 51, 0.08);
        background: linear-gradient(135deg, rgba(183, 72, 54, 0.1), rgba(255, 255, 255, 0.96));
    }

    .owner-meals__header-copy {
        max-width: 42rem;
    }

    .owner-meals__eyebrow {
        margin: 0 0 0.4rem;
        color: #7e2d24;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .owner-meals__header h2 {
        margin: 0 0 0.5rem;
    }

    .owner-meals__header p {
        margin: 0;
        color: #566370;
    }

    .owner-meals__create {
        white-space: nowrap;
    }

    .surface-card.owner-meal-card {
        padding: 1.5rem;
        border-radius: 1.5rem;
        border: 1px solid rgba(31, 41, 51, 0.08);
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 16px 32px rgba(31, 41, 51, 0.08);
    }

    .owner-meal-card + .owner-meal-card {
        margin-top: 1rem;
    }

    .owner-meal-card__media-frame {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 270px;
        padding: 0.75rem;
        border: 1px solid rgba(31, 41, 51, 0.1);
        border-radius: 1rem;
        background: rgba(244, 240, 232, 0.75);
    }

    .owner-meal-card__media-frame img,
    .owner-meal-card__media-frame video {
        max-width: 100%;
        max-height: 270px;
        border-radius: 0.85rem;
    }

    .owner-meal-card__title {
        margin-bottom: 0.6rem;
        font-size: 1.35rem;
    }

    .owner-meal-card__title a {
        text-decoration: none;
    }

    .owner-meal-card__meta {
        display: grid;
        gap: 0.9rem;
    }

    .owner-meal-card__label {
        display: block;
        margin-bottom: 0.2rem;
        color: #566370;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .owner-meal-card__value {
        margin: 0;
        color: #1f2933;
    }

    .owner-meal-card__price {
        font-size: 1.7rem;
        font-weight: 700;
        color: #7e2d24;
    }

    .owner-meal-card__actions {
        display: grid;
        gap: 0.75rem;
        align-content: start;
    }

    .owner-meal-card__actions .btn {
        width: 100%;
    }

    .owner-meals__empty {
        padding: 2rem;
        border-radius: 1.5rem;
        border: 1px dashed rgba(31, 41, 51, 0.18);
        background: rgba(255, 255, 255, 0.8);
        color: #566370;
        text-align: center;
    }

    .owner-meals__divider {
        margin: 0;
        opacity: 0.08;
    }

    .owner-meal-modal label {
        display: block;
        margin-bottom: 0.35rem;
        font-weight: 600;
    }

    .owner-meal-modal input,
    .owner-meal-modal textarea {
        width: 100%;
        padding: 0.65rem 0.8rem;
        border: 1px solid rgba(31, 41, 51, 0.16);
        border-radius: 0.85rem;
    }

    .owner-meal-modal textarea {
        min-height: 120px;
        resize: vertical;
    }

    @media (max-width: 767.98px) {
        .owner-meals__header,
        .surface-card.owner-meal-card {
            padding: 1.25rem;
        }

        .owner-meal-card__price {
            font-size: 1.45rem;
        }
    }
</style>

<div class="container py-5">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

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

    function canCreateMeals()
    {
        $userId = session()->get('user_id');
        $foodTruckModel = new \App\Models\FoodTruckModel();
        $foodTruck = $foodTruckModel->where('user_id', $userId)->first();

        if (empty($foodTruck)) {
            return false;
        }
        return true;
    }
    ?>

    <section class="owner-meals">
        <div class="owner-meals__header">
            <div class="owner-meals__header-copy">
                <p class="owner-meals__eyebrow">Owner Meal Management</p>
                <h2>My Food Truck Meals</h2>
                <p>Review your current menu, tighten up descriptions and ingredients, and update pricing or media without leaving the owner tools area.</p>
            </div>
            <?php if (canCreateMeals()) : ?>
                <a href="<?= base_url('meals/create'); ?>" class="btn btn-primary owner-meals__create">Create A Meal</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($meals)) : ?>
            <?php foreach ($meals as $meal) : ?>
                <article class="surface-card owner-meal-card">
                    <div class="row g-4 align-items-start">
                        <div class="col-lg-5">
                            <?php $mealMedia = json_decode($meal['media']); ?>
                            <?php if (!empty($mealMedia)) : ?>
                                <div id="meal-carousel-<?= $meal['meal_id']; ?>" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php foreach ($mealMedia as $index => $media) : ?>
                                            <div class="carousel-item <?= $index === 0 ? 'active' : ''; ?>">
                                                <div class="owner-meal-card__media-frame">
                                                    <?php if ($media !== null) : ?>
                                                        <?php if (strpos($media, 'mp4') !== false) : ?>
                                                            <video controls>
                                                                <source src="<?= base_url($media); ?>" type="video/mp4">
                                                            </video>
                                                        <?php else : ?>
                                                            <img src="<?= base_url($media); ?>" alt="<?= esc($meal['title']); ?>">
                                                        <?php endif; ?>
                                                    <?php else : ?>
                                                        <p class="mb-0">No media available.</p>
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
                                <div class="owner-meal-card__media-frame">
                                    <p class="mb-0">No media available.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-lg-4">
                            <div class="owner-meal-card__meta">
                                <div>
                                    <h3 class="owner-meal-card__title">
                                        <a href="<?= base_url('meal/' . $meal['meal_id']); ?>"><?= $meal['title']; ?></a>
                                    </h3>
                                    <span class="owner-meal-card__label">Description</span>
                                    <p class="owner-meal-card__value"><?= $meal['description']; ?></p>
                                </div>
                                <div>
                                    <span class="owner-meal-card__label">Ingredients</span>
                                    <p class="owner-meal-card__value"><?= $meal['ingredients']; ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3">
                            <div class="owner-meal-card__actions">
                                <div class="owner-meal-card__price">$<?= $meal['price']; ?></div>
                                <?php if (canEditMeals($meal)) : ?>
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editModal<?= $meal['meal_id']; ?>">
                                        <svg width="16" height="16" fill="currentColor" class="bi bi-pen" viewBox="0 0 16 16">
                                            <path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708l-1.585-1.585z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" onclick="deleteMeal(<?= $meal['meal_id']; ?>)">
                                        <svg width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"></path>
                                            <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"></path>
                                        </svg>
                                        Delete
                                    </button>

                                    <div class="modal fade" id="editModal<?= $meal['meal_id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $meal['meal_id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content owner-meal-modal">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel<?= $meal['meal_id']; ?>">Edit <?= $meal['title']; ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="<?= base_url('meals/edit/' . $meal['meal_id']); ?>" method="post" enctype="multipart/form-data">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label for="edit-title-<?= $meal['meal_id']; ?>">Title</label>
                                                                <input type="text" name="edit-title" id="edit-title-<?= $meal['meal_id']; ?>" value="<?= $meal['title']; ?>">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="edit-price-<?= $meal['meal_id']; ?>">Price</label>
                                                                <input type="number" step="0.01" name="edit-price" id="edit-price-<?= $meal['meal_id']; ?>" value="<?= $meal['price']; ?>">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="edit-description-<?= $meal['meal_id']; ?>">Description</label>
                                                                <textarea name="edit-description" id="edit-description-<?= $meal['meal_id']; ?>"><?= $meal['description']; ?></textarea>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="edit-ingredients-<?= $meal['meal_id']; ?>">Ingredients</label>
                                                                <textarea name="edit-ingredients" id="edit-ingredients-<?= $meal['meal_id']; ?>"><?= $meal['ingredients']; ?></textarea>
                                                            </div>
                                                            <div class="col-12">
                                                                <label for="media-edit-<?= $meal['meal_id']; ?>" class="form-label">Media (up to 8)</label>
                                                                <input type="file" class="form-control" id="media-edit-<?= $meal['meal_id']; ?>" name="media-edit[]" multiple>
                                                            </div>
                                                            <div class="col-12">
                                                                <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else : ?>
                                    <a href="<?= base_url('order/addtobasket/' . $meal['meal_id']); ?>" class="btn btn-primary btn-lg">Add to basket</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="owner-meals__empty">
                <p class="mb-0">No meals found.</p>
            </div>
        <?php endif; ?>
    </section>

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
