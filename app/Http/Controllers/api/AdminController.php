<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public $AdminService;
    public function __construct(AdminService $AdminService)
    {
        $this->AdminService =  $AdminService;
    }


    public function createUsers(Request $request)
    {

    }
}
