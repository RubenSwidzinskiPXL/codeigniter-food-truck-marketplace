<div class="container mt-4 mb-4">
    <h2 class="mb-3">Available Food Trucks</h2>

    <div class="col-md-6 mb-2">
        <form id="filterForm" >
            <div class="input-group">
                <span class="input-group-text">
                    <svg width="16" height="16" fill="currentColor" class="bi bi-filter icon-space" viewBox="0 0 16 16">
                        <path d="M6 10.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5m-2-3a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5m-2-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5"></path>
                    </svg>
                </span>
                <input type="text" class="form-control" name="search" placeholder="Search by name, location or meal" aria-label="Search by name, location or meal">
                <button type="button" id="filterButton" class="btn btn-primary">Filter</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('filterButton').addEventListener('click', function () {
                var formData = new FormData(document.getElementById('filterForm'));
                var xhr = new XMLHttpRequest();

                xhr.open('GET', 'foodtrucks/filter?' + new URLSearchParams(formData).toString(), true);

                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.querySelector('.list-group').innerHTML = xhr.responseText;
                    } else if (xhr.readyState == 4 && xhr.status != 200) {
                        console.log('Error:', xhr.status);
                    }
                };

                xhr.send();
            });
            var filterForm = document.getElementById('filterForm');

            filterForm.addEventListener('submit', function (event) {
                event.preventDefault();

                var formData = new FormData(this);
                var xhr = new XMLHttpRequest();

                xhr.open('GET', 'foodtrucks/filter?' + new URLSearchParams(formData).toString(), true);

                xhr.onreadystatechange = function () {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        document.querySelector('.list-group').innerHTML = xhr.responseText;
                    } else if (xhr.readyState == 4 && xhr.status != 200) {
                        console.log('Error:', xhr.status);
                    }
                };

                xhr.send();
            });
        });
    </script>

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
