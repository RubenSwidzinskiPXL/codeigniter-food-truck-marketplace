<?php
namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table = 'messages';
    protected $primaryKey = 'message_id';
    protected $allowedFields = ['sender_id', 'receiver_id', 'message', 'timestamp'];
    protected $dateFormat = 'datetime';
    protected $returnType = 'array';
    
    // Define custom methods for the message model here




}
