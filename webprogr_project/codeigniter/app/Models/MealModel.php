<?php

namespace App\Models;

use CodeIgniter\Model;

class MealModel extends Model
{
    protected $table = 'meals';
    protected $primaryKey = 'meal_id';
    protected $allowedFields = ['title', 'description', 'ingredients', 'price', 'reviews', 'food_truck_id', 'photos', 'videos'];

}