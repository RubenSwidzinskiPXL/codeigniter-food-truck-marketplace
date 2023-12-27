<div class="container">
        <h2>Food Trucks List</h2>

        <?php if (!empty($foodTrucks)) : ?>
            <ul>
                <?php foreach ($foodTrucks as $foodTruck) : ?>
                    <li>
                        <a href="<?= base_url("foodtrucks/profile/{$foodTruck['id']}"); ?>">
                            <?= $foodTruck['name']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <p>No food trucks found.</p>
        <?php endif; ?>
</div>