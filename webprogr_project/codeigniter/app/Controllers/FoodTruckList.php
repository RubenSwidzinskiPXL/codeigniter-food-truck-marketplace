<?php

namespace App\Controllers;

use App\Models\FoodTruckModel;
use App\Models\MealModel;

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
        $foodTruckModel = new FoodTruckModel();
        $data['foodTruckDetails'] = $foodTruckModel->find($foodTruckId);

        $header = view('header');
        $content = view('foodtruck_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;      
    }

    public function filter()
    {
        $foodTruckModel = new FoodTruckModel();
        $search = $this->request->getVar('search');
        $foodtruckn = $foodTruckModel->like('name', $search)->findAll();       
        $foodtruckm = $this->findFoodTrucksWithCorrectMeals($search);
        $foodtruckl = $this->findFoodTrucksWithCorrectLocations($search);

        $foodTrucks = array_merge($foodtruckm, $foodtruckl, $foodtruckn);
        $data['foodTrucks'] = array_unique($foodTrucks, SORT_REGULAR);

        $content = view('filtered_view', $data);

        return $content;      
    }

    
    private function findFoodTrucksWithCorrectMeals($search)
    {
        $foodTruckModel = new FoodTruckModel();
        $mealModel = new MealModel();
        $mealstitle = $mealModel->like('title', $search)->findAll();
        $mealsdescription = $mealModel->like('description', $search)->findAll();
        $mealsingredients = $mealModel->like('ingredients', $search)->findAll();
        $meals = array_merge($mealstitle, $mealsdescription, $mealsingredients);

        $foodTrucks = array();
        foreach ($meals as $meal) {
            $foodTruck = $foodTruckModel->find($meal['food_truck_id']);
            if (!in_array($foodTruck, $foodTrucks)) {
                array_push($foodTrucks, $foodTruck);
            }
        }

        return $foodTrucks;
    }

    private function findFoodTrucksWithCorrectLocations($search)
    {
        $foodTruckModel = new FoodTruckModel();
        $foodTrucksl = $foodTruckModel->like('locations', $search)->findAll();

        return $foodTrucksl;
    }
}
