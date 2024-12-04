<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function general()
    {
        return view('module.servicerequest.statistics.reports');
    }

    public function vetting()
    {
        return view('module.servicerequest.statistics.vettings');
    }

    public function visit()
    {
        return view('module.servicerequest.statistics.visit');
    }
    public function polygraphy()
    {
        return view('module.servicerequest.statistics.polygraphy');
    }
    public function study()
    {
        return view('module.servicerequest.statistics.study');
    }
    public function analisis()
    {
        return view('module.servicerequest.statistics.analisis');
    }
    public function investigations()
    {
        return view('module.servicerequest.statistics.investigations');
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
