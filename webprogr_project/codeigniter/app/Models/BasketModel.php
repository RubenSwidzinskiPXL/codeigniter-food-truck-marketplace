<?php
namespace App\Models;

use CodeIgniter\Model;

class BasketModel extends Model
{
    protected $table = 'basket';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'meal_id', 'quantity'];
  

    public function getUserBasket($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }
}