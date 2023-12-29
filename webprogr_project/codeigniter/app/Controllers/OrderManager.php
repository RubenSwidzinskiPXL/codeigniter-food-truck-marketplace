<?php

namespace App\Controllers;

class OrderManager extends BaseController
{
    public function checkout(){
        $basketModel = new \App\Models\BasketModel();
        $basketItems = $basketModel->where('user_id', session()->get('user_id'))->findAll();

        $mealModel = new \App\Models\MealModel();
        $foodTruckModel = new \App\Models\FoodTruckModel();

        $total = 0;

        foreach ($basketItems as $item) {
            $meal = $mealModel->find($item['meal_id']);
            $foodTruck = $foodTruckModel->find($meal['food_truck_id']);

            $total += $meal['price'] * $item['quantity'];
        }

        $data = [
            'basketItems' => $basketItems,
            'total' => $total,
        ];

        $header = view('header');
        $content = view('checkout_view', $data);
        $footer = view('footer');
        
        return $header . $content . $footer;
    }
    
    public function addToBasket($mealId)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('warning', 'You need to log in to place orders.');
        }

        $basketModel = new \App\Models\BasketModel();
        $existingItems = $basketModel->where('user_id', session()->get('user_id'))->findAll();

        $mealModel = new \App\Models\MealModel();
        $foodTruckId = $mealModel->find($mealId)['food_truck_id'];

        foreach ($existingItems as $item) {

            if ($foodTruckId != $mealModel->find($item['meal_id'])['food_truck_id']) {
                $basketModel->where('user_id', session()->get('user_id'))->delete();
                break;
            }
        }

        $data = [
            'user_id' => session()->get('user_id'),
            'meal_id' => $mealId,
            'quantity' => 1,
        ];

        $basketModel->insert($data);
        
        return redirect()->to(base_url('foodtruck/viewMealsFrom/' . $foodTruckId))->with('success', 'Item added to basket.');

    }

    public function removeFromBasket($basketMealId) {
        $basketItem = new \App\Models\BasketModel();

        $mealId = $basketItem->find($basketMealId)['meal_id'];

        $basketItem->delete($basketMealId);

        $mealModel = new \App\Models\MealModel();

        $foodtruckId = $mealModel->find($mealId)['food_truck_id'];

        return redirect()->to(base_url('foodtruck/viewMealsFrom/' . $foodtruckId))->with('success', 'Item removed from basket.');
    }

    public function placeOrder() {
        $basketModel = new \App\Models\BasketModel();
        $basketItems = $basketModel->where('user_id', session()->get('user_id'))->findAll();

        $mealModel = new \App\Models\MealModel();

        $total = 0;

        foreach ($basketItems as $item) {
            $meal = $mealModel->find($item['meal_id']);

            $total += $meal['price'] * $item['quantity'];
        }

        $orderModel = new \App\Models\OrderModel();

        $data = [
            'user_id' => session()->get('user_id'),
            'total_amount' => $total,
            'status' => 'Pending',
            'meal_items' => json_encode($basketItems),
            'foodtruck_id' => $mealModel->find($basketItems[0]['meal_id'])['food_truck_id'],
        ];

        $orderModel->insert($data);

        $basketModel->where('user_id', session()->get('user_id'))->delete();

        return redirect()->to(base_url('order/overview'))->with('success', 'Order placed successfully.');

    }

    public function orderOverview() {
        $orderModel = new \App\Models\OrderModel();
        $orders = $orderModel->where('user_id', session()->get('user_id'))->findAll();

        $data = [
            'orders' => $orders,
        ];

        $header = view('header');
        $content = view('orders_view', $data);
        $footer = view('footer');
        
        return $header . $content . $footer;
    }

    public function viewOrders() {
        $orderModel = new \App\Models\OrderModel();
        $allOrders = $orderModel->findAll();

        $orders = array();
        foreach ($allOrders as $order) {
            $foodtruckModel = new \App\Models\FoodTruckModel();
            $foodtruck = $foodtruckModel->find($order['foodtruck_id']);
            if ($foodtruck['user_id'] == session()->get('user_id')) {
                array_push($orders, $order);
            }
        }

        $data = [
            'orders' => $orders,
        ];

        $header = view('header');
        $content = view('orders_view', $data);
        $footer = view('footer');
        
        return $header . $content . $footer;
    }

    public function updateStatus($orderId) {
        $orderModel = new \App\Models\OrderModel();
        $order = $orderModel->find($orderId);

        $order['status'] = $this->request->getPost('new_status');

        $orderModel->save($order);
        
        $notificationModel = new \App\Models\NotificationsModel();
        $notificationData = [
            'user_id' => $order['user_id'],
            'order_id' => $orderId,
            'foodtruck_id' => $order['foodtruck_id'],
            'new_status' => $order['status'],
            'description' => 'Order status updated to ' . $order['status'] . '.',
        ];

        $notificationModel->insert($notificationData);

        return redirect()->to(base_url('order/viewOrders'))->with('success', 'Order status updated successfully.');
    }

    public function leaveReview($orderId) {
        
    }
}
