<style>
    .wrapper div {
        margin-bottom: 5px;
    }
</style>

<div class="container">
    <h2>Update Food Truck Profile</h2>
    <p>Name: <?php echo $foodTruckDetails['name']; ?></p>
    
    <?php if ($foodTruckDetails['profile_picture']) : ?>
        <p>Profile Picture: <img src="<?php echo base_url($foodTruckDetails['profile_picture']); ?>" width="200"></p>
        <p>Additional Pictures: 
            <?php foreach (json_decode($foodTruckDetails['pictures']) as $picture) : ?>
                <img src="<?php echo base_url($picture); ?>" width="200">
            <?php endforeach; ?>
        </p>
    <?php else : ?>
        <p>Profile Picture: <img src="<?php echo base_url('images/default.jpg'); ?>" width="200"></p>
        <p>Additional Pictures: 
            <img src="<?php echo base_url('images/default.jpg'); ?>" width="200"> 
            <img src="<?php echo base_url('images/default.jpg'); ?>" width="200">
        </p>
    <?php endif; ?>

    <p>Description: <?php echo $foodTruckDetails['description']; ?></p>
    <p>Locations: <?php echo $foodTruckDetails['locations']; ?></p>
    <p>Contact Information: <?php echo $foodTruckDetails['contact_info']; ?></p>

    <hr>
    <?php
    function user_has_edit_privilege($foodTruckDetails)
    {
        $role = session()->get('role');
        if ($role == 'regular') {
            return false;
        }
        else {
            $userId = session()->get('user_id');
            if ($foodTruckDetails['user_id'] == $userId) {
                return true;
            }
            else return false;
        }
    }
    ?>
    <?php if (user_has_edit_privilege($foodTruckDetails)) : ?>
        <button type="button" class="btn btn-primary" onclick="$('#edit-profile-form').show();">Edit Profile</button>
    <?php endif; ?>


    <form id="edit-profile-form" action="<?php echo base_url('foodtruck/updateProfile'); ?>" method="post" enctype="multipart/form-data" style="display: none;">
        <div class="wrapper">
            <div class="one">
                <label for="name">Food Truck Name:</label>
                <input type="text" name="name" value="<?php echo $foodTruckDetails['name']; ?>" required>
            </div>

            <div class="two">
                <label for="description">Description:</label>
                <input type="text" name="description" value="<?php echo $foodTruckDetails['description']; ?>" required>
            </div>
            
            <div class="three">
                <label for="locations">Locations:</label>
                <input type="text" name="locations" value="<?php echo $foodTruckDetails['locations']; ?>" required>
            </div>

            <div class="four">
                <label for="contact_info">Contact Information:</label>
                <input type="text" name="contact_info" value="<?php echo $foodTruckDetails['contact_info']; ?>" required>
            </div>

            <div class="five">
                <label for="profile_picture">Profile Picture:</label>
                <input type="file" name="profile_picture">
            </div>

            <div class="six">
                <label for="additional_picture_1">Additional Picture 1:</label>
                <input type="file" name="additional_picture_1">
            </div>

            <div class="seven">
                <label for="additional_picture_2">Additional Picture 2:</label>
                <input type="file" name="additional_picture_2">
            </div>

            <button type="submit">Update Profile</button>
        </div>
    </form>
    <?php if (user_has_edit_privilege($foodTruckDetails)) : ?>
        <a href="<?php echo base_url('dashboard'); ?>" class="btn btn-primary">Back to Dashboard</a>
    <?php endif; ?>
    <?php if (session()->get('role') == 'regular') : ?>
        <a href="<?php echo base_url('foodtrucks'); ?>" class="btn btn-primary">Back to Food Trucks List</a>
    <?php endif; ?>

    <a href="<?php echo base_url('foodtruck/viewMealsFrom/' . $foodTruckDetails['id']); ?>" class="btn btn-primary">View Meals From This Truck</a>

    
</div>
