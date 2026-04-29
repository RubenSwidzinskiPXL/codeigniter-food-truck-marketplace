<?php
$senderId = $sender_id ?? null;
$receiverId = $receiver_id ?? null;

if ($senderId !== null && $receiverId !== null) {
    function fetchChatMessages($senderId, $receiverId)
    {
        $chatModel = new \App\Models\MessageModel();
        $chatMessagesSent = $chatModel
            ->where('sender_id', $senderId)
            ->where('receiver_id', $receiverId)
            ->findAll();

        $chatMessagesReceived = $chatModel
            ->where('sender_id', $receiverId)
            ->where('receiver_id', $senderId)
            ->findAll();

        $chatMessages = array_merge($chatMessagesSent, $chatMessagesReceived);
        usort($chatMessages, function ($a, $b) {
            return strtotime($a['timestamp']) - strtotime($b['timestamp']);
        });

        return $chatMessages;
    }

    $chatMessages = fetchChatMessages($senderId, $receiverId);
    $foodtruckModel = new \App\Models\FoodTruckModel();
    $foodtruck = $foodtruckModel->where('user_id', $receiverId)->first();
    $foodtruckName = $foodtruck['name'] ?? 'Food truck owner';
    ?>
    <div class="container py-5">
        <section class="surface-card p-4 p-lg-5">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4">
                    <div class="surface-card p-4 h-100">
                        <p class="text-uppercase text-muted small mb-2">Customer chat</p>
                        <h1 class="section-title h3 mb-2">Conversation</h1>
                        <p class="text-muted mb-4">Stay in touch with the food truck owner and keep order-related questions in one clear thread.</p>

                        <div class="surface-card p-3 bg-light border">
                            <p class="text-uppercase text-muted small mb-2">Contact</p>
                            <h2 class="h5 mb-1"><?= esc($foodtruckName); ?></h2>
                            <p class="text-muted mb-0">Messages appear below in chronological order.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="surface-card p-3 p-lg-4 mb-4">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
                            <div>
                                <p class="text-uppercase text-muted small mb-1">Thread</p>
                                <h2 class="h4 mb-0">Conversation</h2>
                            </div>
                            <span class="badge bg-light text-dark border"><?= count($chatMessages); ?> message<?= count($chatMessages) === 1 ? '' : 's'; ?></span>
                        </div>

                        <?php if (!empty($chatMessages)) : ?>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($chatMessages as $message) : ?>
                                    <?php $isSender = (int) $message['sender_id'] === (int) $senderId; ?>
                                    <div class="d-flex <?= $isSender ? 'justify-content-end' : 'justify-content-start'; ?>">
                                        <article class="surface-card p-3 <?= $isSender ? 'bg-light border-0' : 'border'; ?>" style="max-width: 42rem; width: 100%;">
                                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                                <p class="fw-bold mb-0"><?= $isSender ? 'You' : 'Foodtruck'; ?></p>
                                                <p class="text-muted small mb-0"><?= $message['timestamp']; ?></p>
                                            </div>
                                            <p class="mb-0"><?= $message['message']; ?></p>
                                        </article>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <div class="surface-card p-4 text-center bg-light border">
                                <h3 class="h5 mb-2">No messages yet</h3>
                                <p class="text-muted mb-0">Start the conversation to contact the food truck owner.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="surface-card p-3 p-lg-4">
                        <p class="text-uppercase text-muted small mb-2">Reply</p>
                        <h2 class="h4 mb-3">Send a message</h2>
                        <form action="<?php echo base_url('chat/send'); ?>" method="post">
                            <input type="hidden" name="sender_id" value="<?php echo $senderId; ?>">
                            <input type="hidden" name="receiver_id" value="<?php echo $receiverId; ?>">
                            <div class="form-outline mb-3">
                                <label class="form-label" for="textAreaExample2">Send a message:</label>
                                <textarea class="form-control" name="message" id="textAreaExample2" rows="4"></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Send message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php
} else {
    echo 'Invalid or missing user IDs.';
}
?>
