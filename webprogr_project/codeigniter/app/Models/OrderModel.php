<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'total_amount', 'status', 'meal_items', 'order_date', 'foodtruck_id'];
    protected $jsonFields = ['meal_items'];

    protected $validationRules = [
        'user_id' => 'required|integer',
        'total_amount' => 'required|numeric',
        'status' => 'permit_empty|string|max_length[50]',
        'meal_items' => 'permit_empty'
    ];
}
