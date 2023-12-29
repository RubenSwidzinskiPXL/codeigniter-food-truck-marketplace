<?php

namespace App\Models;

use CodeIgniter\Model;

class FoodTruckModel extends Model
{
    protected $table = 'food_trucks';
    protected $primaryKey = 'id';
    protected $allowedFields = 
    ['user_id',
    'name',
    'description',
    'locations',
    'flocations', // future locations
    'contact_info',
    'profile_picture',
    'pictures'];

}

