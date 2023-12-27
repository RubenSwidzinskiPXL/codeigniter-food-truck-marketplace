<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $role = session('role');

        $viewName = ($role == 'food_truck_owner') ? 'dashboard_foodtruck_view' : 'dashboard_user_view';

        $session = session();
        $data['success'] = $session->getFlashdata('success'); // Get the success flash message

        $header = view('header');
        $content = view($viewName, $data);
        $footer = view('footer');

        return $header . $content . $footer;
    }



}
