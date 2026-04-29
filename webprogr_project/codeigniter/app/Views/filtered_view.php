<?php if (!empty($foodTrucks)) : ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h2 class="h4 mb-1">Marketplace Results</h2>
            <p class="text-muted mb-0"><?= esc((string) count($foodTrucks)); ?> food truck<?= count($foodTrucks) === 1 ? '' : 's'; ?> matched your search.</p>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-lg-2 g-4">
        <?php foreach ($foodTrucks as $foodTruck) :
            $profileUrl = base_url('foodtrucks/profile/' . $foodTruck['id']);
            $profileImage = !empty($foodTruck['profile_picture']) ? base_url($foodTruck['profile_picture']) : base_url('default.jpg');
            $createdAt = !empty($foodTruck['created_at']) ? date('F j, Y', strtotime($foodTruck['created_at'])) : 'Recently added';
        ?>
            <div class="col">
                <a href="<?= esc($profileUrl); ?>" class="text-decoration-none text-dark d-block h-100">
                    <article class="card h-100 border-0 shadow-sm overflow-hidden">
                        <div class="row g-0 h-100">
                            <div class="col-sm-4">
                                <img
                                    src="<?= esc($profileImage); ?>"
                                    alt="<?= esc($foodTruck['name']); ?> profile picture"
                                    class="img-fluid h-100 w-100"
                                    style="object-fit: cover; min-height: 220px;"
                                >
                            </div>
                            <div class="col-sm-8">
                                <div class="card-body h-100 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                        <div>
                                            <p class="text-uppercase text-muted small fw-semibold mb-1">Food truck profile</p>
                                            <h3 class="h5 mb-0"><?= esc($foodTruck['name']); ?></h3>
                                        </div>
                                        <span class="badge bg-light text-dark border"><?= esc($createdAt); ?></span>
                                    </div>

                                    <p class="text-muted mb-3"><?= esc($foodTruck['description']); ?></p>

                                    <div class="mt-auto">
                                        <p class="mb-2"><strong>Current location:</strong> <?= esc($foodTruck['locations']); ?></p>
                                        <p class="mb-0 text-muted"><strong>Contact:</strong> <?= esc($foodTruck['contact_info']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else : ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-lg-5 text-center">
            <h2 class="h4 mb-2">No food trucks found</h2>
            <p class="text-muted mb-0">Try another name, location, or meal to broaden the marketplace results.</p>
        </div>
    </div>
<?php endif; ?>
