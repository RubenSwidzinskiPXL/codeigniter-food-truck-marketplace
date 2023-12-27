<?php
namespace App\Controllers;

use App\Models\FoodTruckModel;
use CodeIgniter\Session\Session;
use App\Helpers\file_helper;

class FoodTruck extends BaseController
{
    protected $foodTruckModel;
    protected $session;

    public function __construct()
    {
        $this->foodTruckModel = new FoodTruckModel();
        $this->session = \Config\Services::session();
    }

    public function index()
    {
        
        $userId = $this->session->get('user_id');
        $foodTruckDetails = $this->foodTruckModel->where('user_id', $userId)->first();

        if (empty($foodTruckDetails)) {
            log_message('error', 'No food truck record found for user ID: ' . $userId);
        }

        $data['foodTruckDetails'] = $foodTruckDetails;

        $header = view('header');
        $content = view('foodtruck_view', $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }


    public function updateProfile()
    {
        $userId = $this->session->get('user_id');

        $postData = $this->request->getPost();
        $files = $this->request->getFiles();

        $foodTruckDetails = $this->foodTruckModel->where('user_id', $userId)->first();

        if (empty($foodTruckDetails)) {
            log_message('error', 'No food truck record found for user ID: ' . $userId);
        }

        // Update other fields from the form
        $foodTruckDetails['name'] = $postData['name'];
        $foodTruckDetails['description'] = $postData['description'];
        $foodTruckDetails['locations'] = $postData['locations'];
        $foodTruckDetails['contact_info'] = $postData['contact_info'];

        // process profile picture
        if ($profilePicture = $files['profile_picture']) {
            $profilePicturePath = storeUploadedFile($profilePicture, 'profile_pictures');
            $foodTruckDetails['profile_picture'] = $profilePicturePath;
        }

        // process additional pictures
        $additionalPictures = [];
        for ($i = 1; $i <= 2; $i++) {
            $additionalPicture = $files['additional_picture_' . $i];
            if ($additionalPicture) {
                $additionalPictures[] = storeUploadedFile($additionalPicture, 'additional_pictures');
            }
        }

        $foodTruckDetails['pictures'] = json_encode($additionalPictures);

        // Update the food truck record
        $this->foodTruckModel->update($foodTruckDetails['id'], $foodTruckDetails);

        return redirect()->to('dashboard')->with('success', 'Profile updated successfully');
    }
}
