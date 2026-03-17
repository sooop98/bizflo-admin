<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Services\AdminSetupService;

class AdminSetupController extends BaseController
{
    public function createAdmin()
    {
        $service = new AdminSetupService();
        $resultMessage = $service->createAdmin();

        return view('auth/result', ['message' => $resultMessage]);
    }
}