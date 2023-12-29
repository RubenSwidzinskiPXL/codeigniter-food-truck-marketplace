
<?php 
    $notificationModel = new \App\Models\NotificationsModel();
    $notifications = $notificationModel->where('user_id', session()->get('user_id'))->findAll();
?>
<section class="h-100 h-custom" style="background-color: #eee;">
    <div class="container py-5 h-100">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col">
                <?php if (!empty($notifications)) : ?>
                    <ul>
                    <?php foreach ($notifications as $notification) : ?>
                        <div class="alert alert-success" role="alert">
                            <h4 class="alert-heading">Order <?= $notification['order_id']; ?> Updated!</h4>
                            <p><?= $notification['description']; ?></p>
                            <hr>
                            <p class="mb-0">
                            <strong>Order <?= $notification['order_id']; ?></strong> - <?= $notification['description']; ?>
                            <a href="<?= base_url('notifications/delete/' . $notification['id']); ?>">
                                <svg width="30" height="30" fill="red" class="bi bi-trash" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                </svg>
                            </a>
                            </p>
                        </div>
                    <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <p>No notifications available.</p>
                <?php endif; ?>
                    
            </div>
        </div>
    </div>


</section>

