<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function general()
    {
        return view('module.servicerequest.statistics.reports');
    }

    public function administrativo()
    {
        return view('module.servicerequest.statistics.admin');
    }
    public function duediligences()
    {
        return view('module.servicerequest.statistics.duediligences');
    }
}
