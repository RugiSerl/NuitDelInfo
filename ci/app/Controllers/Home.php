<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function getIndex() {
        return 0;
    }

    public function getView() {
        return view('welcome_message');
    }

    public function index(): string
    {
        return view('welcome_message');
    }
}
