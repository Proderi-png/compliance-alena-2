<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use Illuminate\Http\Request;
use App\Services\ServiceRequests;

class ServiceRequestController extends Controller
{

    public $Service;
    public $AdminService;

    public function __construct(ServiceRequests $Service, AdminService $AdminService)
    {
        $this->Service      =  $Service;
        $this->AdminService =  $AdminService;
    }


    public function modifyStatus(Request $request)
    {

    }

    public function modifyResult(Request $request)
    {

    }

    public function createUsers($code)
    {

    }
}
