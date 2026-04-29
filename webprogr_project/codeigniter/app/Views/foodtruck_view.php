<?php
$foodTruckDetails = $foodTruckDetails ?? [];
$userRole = session()->get('role');
$sessionUserId = session()->get('user_id');
$canEdit = $userRole !== 'regular' && !empty($foodTruckDetails['user_id']) && (string) $foodTruckDetails['user_id'] === (string) $sessionUserId;
$canChat = $userRole === 'regular' && !empty($foodTruckDetails['user_id']);
$profileImage = !empty($foodTruckDetails['profile_picture']) ? base_url($foodTruckDetails['profile_picture']) : base_url('default.jpg');
$mealsUrl = base_url('foodtruck/viewMealsFrom/' . ($foodTruckDetails['id'] ?? ''));
$updateUrl = base_url('foodtruck/updateProfile');
$chatUrl = base_url('chat/view');
$pictures = json_decode($foodTruckDetails['pictures'] ?? '[]', true);

if (!is_array($pictures)) {
    $pictures = [];
}
?>

<section class="py-4 py-lg-5">
    <style>
        .foodtruck-profile-hero {
            background: linear-gradient(135deg, rgba(175, 54, 71, 0.96), rgba(88, 22, 31, 0.92));
        }

        .foodtruck-gallery img {
            height: 220px;
            object-fit: cover;
        }
    </style>

    <div class="card border-0 shadow-sm overflow-hidden mb-4">
        <div class="foodtruck-profile-hero text-white p-4 p-lg-5">
            <div class="row g-4 align-items-center">
                <div class="col-md-4 col-lg-3">
                    <img
                        src="<?= esc($profileImage); ?>"
                        alt="<?= esc($foodTruckDetails['name'] ?? 'Food truck'); ?> profile picture"
                        class="img-fluid rounded-4 border border-white border-3 shadow"
                    >
                </div>
                <div class="col-md-8 col-lg-9">
                    <p class="text-uppercase small fw-semibold mb-2 text-white-50">Food Truck Profile</p>
                    <h1 class="display-6 fw-bold mb-3"><?= esc($foodTruckDetails['name'] ?? 'Food Truck'); ?></h1>
                    <p class="lead mb-4"><?= esc($foodTruckDetails['description'] ?? 'A local food truck ready to serve.'); ?></p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-dark px-3 py-2">Current stop: <?= esc($foodTruckDetails['locations'] ?? 'TBD'); ?></span>
                        <?php if (!empty($foodTruckDetails['created_at'])) : ?>
                            <span class="badge bg-transparent border border-light px-3 py-2">Listed <?= esc(date('F j, Y', strtotime($foodTruckDetails['created_at']))); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-lg-5">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body p-4">
                            <p class="text-uppercase text-muted small fw-semibold mb-2">About this truck</p>
                            <h2 class="h4 mb-3">What to expect</h2>
                            <p class="mb-0"><?= esc($foodTruckDetails['description'] ?? 'No description available.'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body p-4">
                            <p class="text-uppercase text-muted small fw-semibold mb-2">Quick details</p>
                            <p class="mb-3"><strong>Current location:</strong><br><?= esc($foodTruckDetails['locations'] ?? 'Not provided'); ?></p>
                            <p class="mb-0"><strong>Future locations:</strong><br><?= esc($foodTruckDetails['flocations'] ?? 'Not provided'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <p class="text-uppercase text-muted small fw-semibold mb-2">Contact</p>
                            <h2 class="h5 mb-3">Reach the team</h2>
                            <p class="mb-0"><?= esc($foodTruckDetails['contact_info'] ?? 'Contact information is not available yet.'); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-uppercase text-muted small fw-semibold mb-2">Marketplace actions</p>
                            <h2 class="h5 mb-3">Continue exploring</h2>
                            <div class="d-grid gap-2 d-sm-flex mt-auto">
                                <a href="<?= esc($mealsUrl); ?>" class="btn btn-danger">View Meal Preparations</a>
                                <?php if ($canChat) : ?>
                                    <button type="button" class="btn btn-outline-secondary" onclick="openChatWithStore(<?= esc((string) $foodTruckDetails['user_id']); ?>)">Open Chat with Store</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <p class="text-uppercase text-muted small fw-semibold mb-2">Gallery</p>
                    <h2 class="h4 mb-0">Additional photos</h2>
                </div>
            </div>

            <?php if (!empty($pictures)) : ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 foodtruck-gallery">
                    <?php foreach ($pictures as $picture) :
                        if (empty($picture)) {
                            continue;
                        }
                    ?>
                        <div class="col">
                            <img src="<?= esc(base_url($picture)); ?>" alt="<?= esc($foodTruckDetails['name'] ?? 'Food truck'); ?> gallery image" class="img-fluid w-100 rounded-4 shadow-sm">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="bg-light rounded-4 p-4 text-muted">
                    No pictures available yet.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($canEdit) : ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <div class="mb-4">
                    <p class="text-uppercase text-muted small fw-semibold mb-2">Owner tools</p>
                    <h2 class="h4 mb-1">Update marketplace profile</h2>
                    <p class="text-muted mb-0">Keep the card, detail page, and gallery current for students reviewing the demo.</p>
                </div>

                <form action="<?= esc($updateUrl); ?>" method="post" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Food Truck Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= esc($foodTruckDetails['name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="locations" class="form-label">Current location</label>
                            <input type="text" class="form-control" id="locations" name="locations" value="<?= esc($foodTruckDetails['locations'] ?? ''); ?>" required>
                        </div>
                        <div class="col-12">
                            <label for="flocations" class="form-label">Future locations</label>
                            <input type="text" class="form-control" id="flocations" name="flocations" value="<?= esc($foodTruckDetails['flocations'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="contact_info" class="form-label">Contact Information</label>
                            <input type="text" class="form-control" id="contact_info" name="contact_info" value="<?= esc($foodTruckDetails['contact_info'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="profile_picture" class="form-label">Profile Picture</label>
                            <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?= esc($foodTruckDetails['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-12">
                            <label for="additional_pictures" class="form-label">Additional Pictures</label>
                            <input type="file" class="form-control" id="additional_pictures" name="additional_pictures[]" multiple accept="image/*">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-danger">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php if ($canChat) : ?>
    <script>
        function openChatWithStore(storeUserId) {
            var senderId = <?= json_encode(session()->get('user_id')); ?>;
            window.location.href = <?= json_encode($chatUrl); ?> + '?sender=' + senderId + '&receiver=' + storeUserId;
        }
    </script>
<?php endif; ?>
