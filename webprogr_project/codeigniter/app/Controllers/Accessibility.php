<?php

namespace App\Controllers;

class Accessibility extends BaseController {
    public function index() {
        $header = view('header');
        $content = view('accessibillity_view');
        $footer = view('footer');

        return $header . $content . $footer;
    }
}