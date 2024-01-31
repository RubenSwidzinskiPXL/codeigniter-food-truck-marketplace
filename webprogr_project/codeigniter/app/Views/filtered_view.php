
    <?php if (!empty($foodTrucks)) : ?>
        <div class="list-group">
            <?php foreach ($foodTrucks as $foodTruck) : ?>
                <a href="<?= base_url("foodtrucks/profile/{$foodTruck['id']}"); ?>" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1"><?= $foodTruck['name']; ?></h5>
                        <small class="text-muted"><?= date('F j, Y', strtotime($foodTruck['created_at'])); ?></small>
                    </div>
                    <img src="<?= base_url("{$foodTruck['profile_picture']}"); ?>" alt="Profile Picture" class="img-fluid mb-2" style="max-width: 100px;">
                    <p class="mb-1"><?= $foodTruck['description']; ?></p>
                    <p class="mb-1"><strong>Locations:</strong> <?= $foodTruck['locations']; ?></p>
                    <small class="text-muted"><?= $foodTruck['contact_info']; ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p>No food trucks found.</p>
    <?php endif; ?>

