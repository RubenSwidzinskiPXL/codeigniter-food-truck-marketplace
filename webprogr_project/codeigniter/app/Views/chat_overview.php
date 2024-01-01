<?php $chatModel = new \App\Models\MessageModel(); 
// Get all chats where the user is either the sender or the receiver
$chats = $chatModel->where('sender_id', session()->get('user_id'))->orWhere('receiver_id', session()->get('user_id'))->findAll();

?>
<?php foreach ($chats as $chat): ?>
    <div class="chat">
        <p>Started by: <?php echo $chat->user_name; ?></p>
        <p>Started at: <?php echo $chat->created_at; ?></p>
        <p>Last message: <?php echo $chat->last_message; ?></p>
    </div>
<?php endforeach; ?>
