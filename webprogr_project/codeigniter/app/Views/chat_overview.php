<?php
$chatModel = new \App\Models\MessageModel();
$foodtruckUserId = session()->get('user_id');
$chats = $chatModel->where('receiver_id', $foodtruckUserId)->findAll();

$lastMessages = [];
foreach ($chats as $chat) {
    $otherUserId = ($chat['sender_id'] == $foodtruckUserId) ? $chat['receiver_id'] : $chat['sender_id'];
    if (!isset($lastMessages[$otherUserId])) {
        $lastMessages[$otherUserId] = $chat;
    } else {
        if ($chat['timestamp'] > $lastMessages[$otherUserId]['timestamp']) {
            $lastMessages[$otherUserId] = $chat;
        }
    }
}
?>

<script>
    function openChatWithCustomer(customerId) {
        var senderId = <?php echo json_encode(session()->get('user_id')); ?>;

        window.location.href = '<?php echo base_url("chatfoodtruck/view"); ?>' + '?sender=' + senderId + '&receiver=' + customerId;
    }
</script>

<div class="container py-5">
    <section class="surface-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3 mb-4">
            <div>
                <p class="text-uppercase text-muted small mb-2">Owner messaging</p>
                <h1 class="section-title h3 mb-2">Messages Overview</h1>
                <p class="text-muted mb-0">Review recent customer threads and reopen the matching conversation from one shared inbox surface.</p>
            </div>
            <div class="surface-card p-3 text-center">
                <p class="text-uppercase text-muted small mb-1">Active chats</p>
                <h2 class="h4 mb-0"><?= count($lastMessages); ?></h2>
            </div>
        </div>

        <?php if (!empty($lastMessages)) : ?>
            <div class="row g-3">
                <?php foreach ($lastMessages as $lastMessage) : ?>
                    <?php
                    $otherUserId = ($lastMessage['sender_id'] == $foodtruckUserId) ? $lastMessage['receiver_id'] : $lastMessage['sender_id'];
                    $userModel = new \App\Models\UserModel();
                    $otherUser = $userModel->find($otherUserId);
                    $otherUsername = $otherUser['username'] ?? 'Customer';
                    $messageContent = $lastMessage['message'];
                    $timestamp = $lastMessage['timestamp'];
                    ?>

                    <div class="col-12 col-lg-6">
                        <a href="#" onclick="openChatWithCustomer(<?= $otherUserId ?>)" class="surface-card d-block p-4 h-100 text-decoration-none text-dark">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <p class="text-uppercase text-muted small mb-1">Customer</p>
                                    <h2 class="h5 mb-0"><?= esc($otherUsername); ?></h2>
                                </div>
                                <span class="badge bg-light text-dark border">Open chat</span>
                            </div>
                            <p class="text-muted mb-2">Message: <?= esc($messageContent); ?></p>
                            <p class="small text-muted mb-0">Sent at: <?= esc($timestamp); ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="surface-card p-4 text-center bg-light border">
                <h2 class="h5 mb-2">No conversations yet</h2>
                <p class="text-muted mb-0">Customer messages will appear here once a conversation has started.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
