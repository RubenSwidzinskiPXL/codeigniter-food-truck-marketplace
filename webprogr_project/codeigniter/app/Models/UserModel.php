<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'Users';
    protected $primaryKey = 'user_id';
    protected $allowedFields = ['username', 'password', 'email', 'user_type', 'profile_image', 'role'];
    
    public function getUserDetails($userId)
    {
        return $this->where('user_id', $userId)->first();
    }

}