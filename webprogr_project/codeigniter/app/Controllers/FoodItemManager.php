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
        $postData['media'] = json_encode(['images/default.jpg']);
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

        $mealDetails['title'] = $postData['edited_title'];
        $mealDetails['description'] = $postData['edited_description'];
        $mealDetails['ingredients'] = $postData['edited_ingredients'];
        $mealDetails['price'] = $postData['edited_price'];

        $files = $this->request->getFiles();

        $media = [
            'photos' => [],
            'videos' => [], 
        ];

        // process photos
        if ($profilePicture = $files['edit_photo'] ?? null) {
            if ($profilePicture->isValid() && !$profilePicture->hasMoved()) {
                $profilePicturePath = storeUploadedFile($profilePicture, 'images');
                $media[] = $profilePicturePath;
            }
        }

        // process videos
        if ($video = $files['edit_video'] ?? null) {
            if ($video->isValid() && !$video->hasMoved()) {
                $videoPath = storeUploadedFile($video, 'videos');
                $media['videos'][] = $videoPath;
            }
        }

        log_message('debug', 'Media: ' . json_encode($media));

        $mealDetails['media'] = json_encode($media);

        $this->mealModel->update($mealId, $mealDetails);

        return redirect()->to('foodtruck/viewMeals')->with('success', 'Meal updated successfully');
    }



    public function deleteMeal($mealId)
    {
        $this->mealModel->delete($mealId);
        return redirect()->to('foodtruck/viewMeals')->with('success', 'Meal deleted successfully');
    }

}
