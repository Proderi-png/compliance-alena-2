<?php

namespace App\Http\Controllers;

use App\Models\ProviderModel;
use App\Models\ServiceRequestModel;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\CompaniesService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{

    /**
     * MODULO USUARIOS
    */
    public function index()
    {
        return view('admin.users.index');
    }

    public function user_edit($user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function user_create()
    {
        return view('admin.users.create');
    }


    /**
     * MODULO CLIENTES
    */

    public function clients()
    {
        return view('admin.clients.index');
    }

    public function client_create()
    {
        return view('admin.clients.create');
    }

    public function client($id)
    {
        // return CompaniesService::getUsersByCompany($id);
        $companies = CompaniesService::getCompany($id);
        return view('admin.clients.show', compact('companies'));
    }

    public function client_user_create($id)
    {
        return view('admin.clients.users.create', compact('id'));
    }

    public function client_user_edit($id, $user_id)
    {
        return view('admin.clients.users.edit', compact('id', 'user_id'));
    }


    public function client_edit($id)
    {
        return view('admin.clients.edit', compact('id'));
    }

    /**
     * MODULO PROVEEDORES
    */
    public function suppliers()
    {
        return view('admin.suppliers.index');
    }

    public function supplier_create()
    {
        return view('admin.suppliers.create');
    }

    public function supplier_edit($suppler)
    {
        return view('admin.suppliers.edit', compact('suppler'));
    }



    /**
     * MODULO ADMINISTRATOR
     */

    public function administrator_users()
    {
        return view('module.administrator.users.index');
    }

    public function administrator_users_create()
    {
        return view('module.administrator.users.create');
    }

    public function administrator_users_edit($user_id)
    {
        return view('module.administrator.users.edit', compact('user_id'));
    }

    /**
     * MODULO ROLES Y PERMISOS
     */
    public function role_permissions()
    {
        return view('admin.roles.permissions');
    }

    /**
     * MODULO OFICIAL DE CUMPLIMIENTO
     */
    public function oficial_clients()
    {
        return view('oficial.clients.index');
    }

    public function oficial_client_show($id)
    {
        return view('oficial.clients.show', compact('id'));
    }

    public function oficial_client_user_create($id)
    {
        return view('oficial.clients.users.create', compact('id'));
    }

    public function oficial_segmentations()
    {
        return view('oficial.segmentation.index');
    }
}
