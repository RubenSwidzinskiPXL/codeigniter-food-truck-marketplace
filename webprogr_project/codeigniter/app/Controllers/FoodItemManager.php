<?php

namespace App\Controllers;

use App\Models\MealModel;
use App\Models\FoodTruckModel;
use CodeIgniter\Session\Session;
use App\Helpers\file_helper;

class FoodItemManager extends BaseController
{
    
    protected $mealModel;
    protected $session;
    protected $foodTruckModel;

    public function __construct()
    {
        $this->mealModel = new MealModel();
        $this->foodTruckModel = new FoodTruckModel();
        $this->session = \Config\Services::session();
    }

    public function viewMeals()
    {
        $userId = $this->session->get('user_id');
        $foodtruckId = $this->foodTruckModel->where('user_id', $userId)->first()['id'];

        $meals = $this->mealModel->where('food_truck_id', $foodtruckId)->findAll();

        $data['meals'] = $meals;

        $header = view('header');
        $content = view('fooditemmanagement_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function viewMealsFrom($foodTruckId)
    {
        $meals = $this->mealModel->where('food_truck_id', $foodTruckId)->findAll();

        $data['meals'] = $meals;

        $header = view('header');
        $content = view('fooditemmanagement_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function createMeal()
    {        
        $userId = $this->session->get('user_id');
        $foodtruckId = $this->foodTruckModel->where('user_id', $userId)->first()['id'];
        $postData = $this->request->getPost();
        $postData['food_truck_id'] = $foodtruckId;
        $postData['title'] = "New Meal";
        $this->mealModel->insert($postData);

        return redirect()->to('foodtruck/viewMeals')->with('success', 'Meal created successfully');
    }

    public function editMeal($mealId)
    {
        $postData = $this->request->getPost();
        $mealDetails = $this->mealModel->where('meal_id', $mealId)->first();

        if (empty($postData)) {
            return redirect()->to('foodtruck/viewMeals')->with('error', 'No data to update.');
        }

        $mealDetails['title'] = $postData['edit-title'];
        $mealDetails['description'] = $postData['edit-description'];
        $mealDetails['ingredients'] = $postData['edit-ingredients'];
        $mealDetails['price'] = $postData['edit-price'];

        $files = $this->request->getFiles();

        
        $media = [];
        if (isset($files['media-edit']) && is_array($files['media-edit'])) {
            foreach ($files['media-edit'] as $mediaFile) {
                $mediaPath = storeUploadedFile($mediaFile, 'media-edit');
                $media[] = $mediaPath;
            }
        }
        
        $mealDetails['media'] = json_encode($media);

        $this->mealModel->update($mealId, $mealDetails);

        return redirect()->to('foodtruck/viewMeals')->with('success', 'Meal updated successfully');
    }


    public function deleteMeal($mealId)
    {
        $this->mealModel->delete($mealId);
        return redirect()->to('foodtruck/viewMeals')->with('success', 'Meal deleted successfully');
    }


    public function viewMeal($mealId) {
        $meal = $this->mealModel->find($mealId);

        $data['meal'] = $meal;

        $header = view('header');
        $content = view('meal_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;

    }

}
