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