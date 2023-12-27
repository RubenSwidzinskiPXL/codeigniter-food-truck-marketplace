<?php

namespace App\Models;
use CodeIgniter\Model;


class ReviewModel extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'content', 'rating', 'user_id'];

    // Add your custom methods and functions here
}
