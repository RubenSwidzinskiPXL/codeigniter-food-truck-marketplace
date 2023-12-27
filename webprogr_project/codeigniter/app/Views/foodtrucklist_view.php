<div class="container mt-4 mb-4">
    <h2 class="mb-3">Available Food Trucks</h2>

    TODO FILTERS
    <div class="col-md-6" bis_skin_checked="1">
        <div class="input-group" bis_skin_checked="1">
            <span class="input-group-text" id="basic-addon1">
                <svg width="16" height="16" fill="currentColor" class="bi bi-filter icon-space" viewBox="0 0 16 16">
                    <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"></path>
                </svg>
            </span>
            <input type="text" class="form-control" placeholder="Input group example" aria-label="Input group example" aria-describedby="basic-addon1">
        </div>
    </div>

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
</div>
