<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $header = view('header');

        $content = view('homescreen_view'); // The main content view
        
        $footer = view('footer');

        return $header . $content . $footer;
    }
}
