<?php

namespace App\Controllers;

use App\Models\FoodTruckModel;

class FoodTruckList extends BaseController
{
    public function index()
    {
        $foodTruckModel = new FoodTruckModel();
        $data['foodTrucks'] = $foodTruckModel->findAll();

        
        $header = view('header');
        $content = view('foodtrucklist_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
        
    }

    public function profile($foodTruckId)
    {
        // You can implement logic to fetch and display a specific food truck profile
        $foodTruckModel = new FoodTruckModel();
        $data['foodTruckDetails'] = $foodTruckModel->find($foodTruckId);

        $header = view('header');
        $content = view('foodtruck_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;      
    }
}
