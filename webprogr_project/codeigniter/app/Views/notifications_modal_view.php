<?php
$notificationModel = new \App\Models\NotificationsModel();
$notifications = $notificationModel->where('user_id', session()->get('user_id'))->findAll();
?>
<div class="container py-5">
    <section class="surface-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
            <div>
                <p class="text-uppercase text-muted small mb-2">Order updates</p>
                <h1 class="section-title h3 mb-2">Notifications</h1>
                <p class="text-muted mb-0">Track order status changes and clear individual updates once you have reviewed them.</p>
            </div>
            <div class="surface-card p-3 text-center">
                <p class="text-uppercase text-muted small mb-1">Unread items</p>
                <h2 class="h4 mb-0"><?= count($notifications); ?></h2>
            </div>
        </div>

        <?php if (!empty($notifications)) : ?>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($notifications as $notification) : ?>
                    <article class="surface-card p-3 p-lg-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">
                            <div>
                                <p class="text-uppercase text-muted small mb-2">Order <?= $notification['order_id']; ?></p>
                                <h2 class="h5 mb-2">Order <?= $notification['order_id']; ?> Updated!</h2>
                                <p class="mb-2"><?= $notification['description']; ?></p>
                                <p class="text-muted mb-0">
                                    <strong>Order <?= $notification['order_id']; ?></strong> - <?= $notification['description']; ?>
                                </p>
                            </div>
                            <a href="<?= base_url('notifications/delete/' . $notification['id']); ?>" class="btn btn-outline-danger align-self-md-start" aria-label="Delete notification for order <?= $notification['order_id']; ?>">
                                <svg width="18" height="18" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16" aria-hidden="true">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                </svg>
                                <span class="ms-1">Delete</span>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="surface-card p-4 text-center bg-light border">
                <h2 class="h5 mb-2">No notifications available</h2>
                <p class="text-muted mb-0">Order status updates will appear here when activity happens in the marketplace.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
