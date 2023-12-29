<?php if (isset($success)) : ?>
    <div class="alert alert-success">
        <?= $success ?>
    </div>
<?php endif; ?>


<main>
    <h1>Welcome to the User Dashboard</h1>
    
    <a href="<?php echo base_url('order/overview'); ?>" class="btn btn-primary">Orders overview</a>


</main>