<?php

namespace App\Controllers;

class Review extends BaseController
{
    public function reviewPrompt($orderId)
    {
        $orderModel = new \App\Models\OrderModel();
        $order = $orderModel->find($orderId);

        $mealItems = json_decode($order['meal_items'], true);

        $data = [
            'order' => $order,
            'mealItems' => $mealItems,
        ];

        $header = view('header');
        $content = view('review_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function editReview($reviewId)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $review = $reviewModel->find($reviewId);

        $data = [
            'review' => $review,
        ];

        $header = view('header');
        $content = view('edit_review_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function updateReview($reviewId)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $review = $reviewModel->find($reviewId);

        $reviewModel->save([
            'id' => $review['id'],
            'rating' => $this->request->getPost('rating'),
            'review' => $this->request->getPost('review'),
        ]);

        $confirmMessage = 'Review submitted successfully!';
        session()->setFlashdata('confirm_message', $confirmMessage);

        $mealId = $review['meal_id'];


        return redirect()->to('/meal/' . $mealId);
    }

    public function placeReview($mealId)
    {
        $reviewModel = new \App\Models\ReviewModel();
        $mealModel = new \App\Models\MealModel();
        $meal = $mealModel->find($mealId);

        $reviewModel->save([
            'meal_id' => $meal['meal_id'],
            'user_id' => session()->get('user_id'),
            'rating' => $this->request->getPost('rating'),
            'review' => $this->request->getPost('review'),
        ]);

        $confirmMessage = 'Review submitted successfully!';
        session()->setFlashdata('confirm_message', $confirmMessage);

        return redirect()->to('/meal/' . $mealId);
        
    }

}