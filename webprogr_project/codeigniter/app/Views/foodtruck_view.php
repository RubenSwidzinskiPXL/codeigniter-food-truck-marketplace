<section class="h-100 gradient-custom-2">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-lg-12 col-xl-10">
                <div class="card" style="max-width: 100%; margin: auto;">
                    <div class="rounded-top text-white d-flex flex-row" style="background-color: #AF3647; min-height: 200px;">
                        <div class="ms-4 mt-5 d-flex flex-column" style="width: 150px;">
                            <?php if ($foodTruckDetails['profile_picture']) : ?>
                                <img src="<?php echo base_url($foodTruckDetails['profile_picture']); ?>" alt="Profile Picture"
                                    class="img-fluid img-thumbnail mt-4 mb-2" style="width: 150px; z-index: 1">
                            <?php else : ?>
                                <img src="<?php echo base_url('/default.jpg'); ?>" alt="Default Picture"
                                    class="img-fluid img-thumbnail mt-4 mb-2" style="width: 150px; z-index: 1">
                            <?php endif; ?>
                            <?php
                            function user_has_edit_privilege($foodTruckDetails)
                            {
                                $role = session()->get('role');
                                if ($role == 'regular') {
                                    return false;
                                } else {
                                    $userId = session()->get('user_id');
                                    if ($foodTruckDetails['user_id'] == $userId) {
                                        return true;
                                    } else return false;
                                }
                            }
                            ?>
                        </div>
                        <div class="ms-3" style="margin-top: 130px;">
                            <h5><?php echo $foodTruckDetails['name']; ?></h5>
                            <p><strong>Current location:</strong> <?php echo $foodTruckDetails['locations']; ?></p>
                        </div>
                    </div>
                    <div class="card-body p-4 text-black">
                        <div class="mb-5">
                            <p class="lead fw-normal mb-1">About</p>
                            <div class="p-4" style="background-color: #f8f9fa;">
                                <p class="font-italic mb-1"><?php echo $foodTruckDetails['description']; ?></p>
                            </div>
                            <p class="lead fw-normal mb-1">Future Locations</p>
                            <div class="p-4" style="background-color: #f8f9fa;">
                                <p class="font-italic mb-1"><?php echo $foodTruckDetails['flocations']; ?></p>
                            </div>
                            <p class="lead fw-normal mb-1">Contact Information</p>
                            <div class="p-4" style="background-color: #f8f9fa;">
                                <p class="font-italic mb-1"><?php echo $foodTruckDetails['contact_info']; ?></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                            <a href="<?php echo base_url('foodtruck/viewMealsFrom/' . $foodTruckDetails['id']); ?>"
                                class="btn btn-outline-dark" data-mdb-ripple-color="dark">
                                View Foodtruck Meal Preparations
                            </a>
                        </div>
                        <?php if ( $role = session()->get('role') == 'regular') : ?>
                            <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                                <?php $storeUserId = $foodTruckDetails['user_id']; ?>
                                <a href="#" class="btn btn-outline-dark" onclick="openChatWithStore(<?php echo $storeUserId; ?>)">
                                    Open Chat with Store
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <p class="lead fw-normal mb-0">Additional photos</p>
                        </div>
                        <div class="row g-2">
                        <?php
                            $pictures = json_decode($foodTruckDetails['pictures']);
                            if (is_array($pictures) || is_object($pictures)) {
                                foreach ($pictures as $picture) :
                                    if ($picture !== null) :
                            ?>
                                        <div class="col mb-2">
                                            <img src="<?php echo base_url($picture); ?>" alt="Food Truck Image" class="w-100 rounded-3">
                                        </div>
                                    <?php endif;
                                endforeach;
                            } else {
                                echo '<p>No pictures available</p>';
                            }
                            ?>
                        </div>
                        
                            <?php if (user_has_edit_privilege($foodTruckDetails)) : ?>
                            <form action="<?php echo base_url('foodtruck/updateProfile'); ?>" method="post"
                                enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Food Truck Name:</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="<?php echo $foodTruckDetails['name']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="locations" class="form-label">Current location:</label>
                                    <input type="text" class="form-control" id="locations" name="locations"
                                        value="<?php echo $foodTruckDetails['locations']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="flocations" class="form-label">Future locations:</label>
                                    <input type="text" class="form-control" id="flocations" name="flocations"
                                        value="<?php echo $foodTruckDetails['flocations']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="contact_info" class="form-label">Contact Information:</label>
                                    <input type="text" class="form-control" id="contact_info" name="contact_info"
                                        value="<?php echo $foodTruckDetails['contact_info']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description:</label>
                                    <input type="text" class="form-control" id="description" name="description"
                                        value="<?php echo $foodTruckDetails['description']; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="profile_picture" class="form-label">Profile Picture:</label>
                                    <input type="file" class="form-control" id="profile_picture" name="profile_picture">
                                </div>
                                <div class="    mb-3">
                                    <label for="additional_pictures[]" class="form-label">Additional Pictures (up to 8):</label>
                                    <input type="file" class="form-control" id="additional_pictures" name="additional_pictures[]" multiple accept="image/*">
                                </div>
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function openChatWithStore(storeUserId) {
        var senderId = <?php echo json_encode(session()->get('user_id')); ?>;
        window.location.href = '<?php echo base_url("chat/view"); ?>' + '?sender=' + senderId + '&receiver=' + storeUserId;
    }
</script>


