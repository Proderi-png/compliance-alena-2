<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CounterpartyTypesController extends Controller
{
    public function index()
    {
        return view('admin.counterparty-types.index');
    }

    public function create()
    {
        return view('admin.counterparty-types.create');
    }

    public function edit($id)
    {
        return view('admin.counterparty-types.edit', compact('id'));
    }
}
