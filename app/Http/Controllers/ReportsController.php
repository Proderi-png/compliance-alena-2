<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportsController extends Controller
{

    public function general()
    {
        return view('module.servicerequest.reports.general');
    }

    public function generar()
    {
        return view('module.servicerequest.reports.generar');
    }

    public function accountant()
    {
        return view('module.accountant.reports.accountant');
    }

    public function administrative()
    {
        return view('module.administrative.reports.administrative');
    }
}
