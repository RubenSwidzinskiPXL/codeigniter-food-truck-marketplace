<?php
namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = ['order_id', 'meal_id', 'user_id', 'rating', 'review'];

    public function getReviewsByMealId($mealId)
    {
        $reviews = $this->where('meal_id', $mealId)->findAll();
        return $reviews;
    }
}