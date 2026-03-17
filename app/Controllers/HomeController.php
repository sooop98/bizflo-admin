<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\UserService;

class HomeController extends BaseController
{
    public function index()
    {
        return view('index');
    }
}
