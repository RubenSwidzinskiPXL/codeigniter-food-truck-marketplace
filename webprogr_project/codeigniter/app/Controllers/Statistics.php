<?php

namespace App\Controllers;

class Statistics extends BaseController
{
    public function index()
    {
        $data = [];

        $orderModel = new \App\Models\OrderModel();
        $userId = session()->get('user_id');

        $foodtruckModel = new \App\Models\FoodTruckModel();
        $foodtruck = $foodtruckModel->where('user_id', $userId)->find();

        $orders = $orderModel->where('foodtruck_id', $foodtruck[0]['id'])->findAll();

        $data['orderCount'] = count($orders);

        $data['revenue'] = 0;
        foreach ($orders as $order) {
            $data['revenue'] += $order['total_amount'];
        }
         
        $header = view('header');
        $content = view('statistics_view', $data);
        $footer = view('footer');
        
        return $header . $content . $footer;
    }
}