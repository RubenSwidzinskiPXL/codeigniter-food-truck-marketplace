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

<h2>Messages overview:</h2>
<hr>
<div class="card mask-custom" bis_skin_checked="1">
    <div class="card-body" bis_skin_checked="1">
        <ul class="list-unstyled mb-0">
            <?php foreach ($lastMessages as $lastMessage) : ?>
                <?php
                $otherUserId = ($lastMessage['sender_id'] == $foodtruckUserId) ? $lastMessage['receiver_id'] : $lastMessage['sender_id'];
                $userModel = new \App\Models\UserModel();
                $otherUser = $userModel->find($otherUserId);
                $otherUsername = $otherUser['username'];
                $messageContent = $lastMessage['message'];
                $timestamp = $lastMessage['timestamp'];
                ?>

                <li class="p-2 mb-3 border" style="border: 1px solid rgba(0, 0, 0, 0.125); border-radius: 0.375rem;">
                    <a href="#" onclick="openChatWithCustomer(<?= $otherUserId ?>)" class="d-flex justify-content-between link-dark text-decoration-none">
                        <div class="d-flex flex-row" bis_skin_checked="1">
                            <div class="pt-1" bis_skin_checked="1">
                                <p class="fw-bold mb-0"><?= $otherUsername ?></p>
                                <p class="small text-black">Message: <?= $messageContent ?></p>
                                <p class="small text-muted">Sent at: <?= $timestamp ?></p>
                            </div>
                        </div>
                    </a>
                </li>

            <?php endforeach; ?>
        </ul>
    </div>
</div>
