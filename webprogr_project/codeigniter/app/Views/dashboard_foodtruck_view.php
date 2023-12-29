<?php if (isset($success)) : ?>
    <div class="alert alert-success">
        <?= $success ?>
    </div>
<?php endif; ?>


<main>
    <h1>Welcome to the Food Truck Dashboard</h1>
    
    <a href="<?php echo base_url('foodtruck/view'); ?>" class="btn btn-primary">View My Food Truck Page</a>
    <a href="<?php echo base_url('foodtruck/viewMeals'); ?>" class="btn btn-primary">View My Food Truck Meals</a>
    <a href="<?php echo base_url('order/viewOrders'); ?>" class="btn btn-primary">View My Food Truck Orders</a>

</main>