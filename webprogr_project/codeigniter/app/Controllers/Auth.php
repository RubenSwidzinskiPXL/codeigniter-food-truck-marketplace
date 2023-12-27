<?php

namespace App\Controllers;

class Auth extends BaseController {

    public function register() {
        $header = view('header');
        
        $data = ['validation' => \Config\Services::validation()];
    
        $content = view('Auth/register_view', $data);
        
        $footer = view('footer');
    
        return $header . $content . $footer;
    }

    public function registerProcess() {
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm_password = $this->request->getPost('confirm_password');
        $role = $this->request->getPost('role');
        $validation = \Config\Services::validation();
    
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'confirm_password' => $confirm_password,
            'role' => $role,
            'validation' => $validation,
        ];
    
        $validation->setRules([
            'username' => 'required|min_length[5]|max_length[20]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[20]',
            'confirm_password' => 'required|matches[password]',
            'role' => 'required'
        ]);
    
        $validation->withRequest($this->request)->run();
    
        if ($validation->getErrors()) {
            $header = view('header');
            $content = view('Auth/register_view', $data);
            $footer = view('footer');
    
            return $header . $content . $footer;
        } else {
            $model = new \App\Models\UserModel();
    
            $model->save([
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => $role
            ]);
    
            return redirect()->to(base_url('login'));
        }
    }

    public function foodtruckRegister() {
        $header = view('header');

        $data = ['validation' => \Config\Services::validation()];
        $content = view('Auth/foodtruck_register_view', $data);
        
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function foodtruckRegisterProcess() {
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm_password = $this->request->getPost('confirm_password');
        $validation = \Config\Services::validation();
    
        $data = [
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'confirm_password' => $confirm_password,
            'validation' => $validation,
        ];
    
        $validation->setRules([
            'username' => 'required|min_length[5]|max_length[20]|is_unique[users.username]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[20]',
            'confirm_password' => 'required|matches[password]',
        ]);
    
        $validation->withRequest($this->request)->run();
    
        if ($validation->getErrors()) {
            $header = view('header');
            $content = view('Auth/foodtruck_register_view', $data);
            $footer = view('footer');
    
            return $header . $content . $footer;
        } else {
            $model = new \App\Models\UserModel();
    
            // Save user
            $success = $model->save([
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role' => "food_truck_owner"
            ]);
    
            if ($success) {
                // Get the last inserted ID
                $userId = $model->insertID();
    
                // Create foodtruck entry
                $foodtruckModel = new \App\Models\FoodTruckModel();
                $foodtruckModel->save([
                    'user_id' => $userId,
                    'name' => $username . "'s Food Truck",
                    'locations' => 'Unknown',
                    'description' => 'Unknown',
                    'contact_info' => 'Unknown',
                ]);
    
                return redirect()->to(base_url('login'));
            } else {
                // Handle the case where user insertion fails
                // Redirect or show an error message
                return redirect()->to(base_url('foodtruck_register'))->with('error', 'Failed to register user');
            }
        }
    }

    public function login() {
        $header = view('header');

        $content = view('Auth/login_view');
        
        $footer = view('footer');

        return $header . $content . $footer;
    }

    public function loginProcess() {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
    
        $model = new \App\Models\UserModel();
        $user = $model->where('username', $username)->first();
    
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session = session();
    
                $session_data = [
                    'username' => $user['username'],
                    'user_id' => $user['user_id'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'logged_in' => TRUE
                ];
    
                $session->set($session_data);

                var_dump($_SESSION); // debug
    
                // Flash success message
                $session->setFlashdata('success', 'Login successful.');
    
                return redirect()->to(route_to('Dashboard'));
            } else {
                $data['error'] = 'Invalid password';
                $header = view('header');
                $content = view('Auth/login_view', $data);
                $footer = view('footer');
    
                return $header . $content . $footer;
            }
        } else {
            $data['error'] = 'Invalid username';
    
            $header = view('header');
            $content = view('Auth/login_view', $data);
            $footer = view('footer');
    
            return $header . $content . $footer;
        }
    }

    public function logout() {
        $session = session();
        $session->destroy();
    
        return redirect()->to(base_url('/'));
    }
    
    
}
