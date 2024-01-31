<?php
    $senderId = $sender_id ?? null;
    $receiverId = $receiver_id ?? null; 

    if ($senderId !== null && $receiverId !== null) {
        function fetchChatMessages($senderId, $receiverId) {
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
                usort($chatMessages, function($a, $b) {
                    return strtotime($a['timestamp']) - strtotime($b['timestamp']);
                });

            return $chatMessages;
        }

    $chatMessages = fetchChatMessages($senderId, $receiverId);
?>

    <section style="background-color: #eee;">
        <div class="container py-5">

            <div class="row">

                <div class="col-md-6 col-lg-5 col-xl-4 mb-4 mb-md-0">

                    <h5 class="font-weight-bold mb-3 text-center text-lg-start">Chat with foodtruck owner</h5>

                    <div class="card">
                        <div class="card-body">

                            <ul class="list-unstyled mb-0">
                                <?php
                                $foodtruckModel = new \App\Models\FoodTruckModel();
                                $foodtruck = $foodtruckModel->where('user_id', $receiverId)->first();
                                $foodtruckName = $foodtruck['name'];
                                echo '<li class="p-2 border-bottom" style="background-color: #eee;">' . $foodtruckName . '</li>';
                                ?>
                            </ul>

                        </div>
                    </div>

                </div>

                <div class="col-md-6 col-lg-7 col-xl-8">

                    <ul class="list-unstyled">
                        <?php
                        if (!empty($chatMessages)) {
                            echo '<ul class="list-unstyled">';
                            foreach ($chatMessages as $message) {
                                echo '<ul class="list-unstyled">';
                                echo '<li class="d-flex justify-content-between mb-4">';
                                echo '<div class="card w-100 '.(($message['sender_id'] == $senderId) ? 'bg-light-blue' : '').'">';
                                echo '<div class="card-header d-flex justify-content-between p-3">';
                                $username = ($message['sender_id'] == $senderId) ? 'You' : 'Foodtruck'; // Display 'You' for the sender
                                echo '<p class="fw-bold mb-0">' . $username . '</p>';
                                echo '<p class="text-muted small mb-0"><i class="far fa-clock"></i> ' . $message['timestamp'] . '</p>';
                                echo '</div>';
                                echo '<div class="card-body">';
                                echo '<p class="mb-0">' . $message['message'] . '</p>';
                                echo '</div>';
                                echo '</div>';
                                echo '</li>';
                                echo '</ul>';
                            }
                            echo '</ul>';
                        }
                        ?>
                    </ul>

                    <div class="bg-white mb-3">
                        <form action="<?php echo base_url('chat/send'); ?>" method="post">
                            <input type="hidden" name="sender_id" value="<?php echo $senderId; ?>">
                            <input type="hidden" name="receiver_id" value="<?php echo $receiverId; ?>">
                            <div class="form-outline">
                                <label class="form-label" for="textAreaExample2">Send a message:</label>
                                <textarea class="form-control" name="message" id="textAreaExample2" rows="4"></textarea>
                            </div>
                            <button type="submit" class="btn btn-info btn-rounded float-end">Send message</button>
                        </form>
                    </div>

                </div>

            </div>

        </div>
    </section>
<?php
    } else {
        echo 'Invalid or missing user IDs.';
    }
?>
