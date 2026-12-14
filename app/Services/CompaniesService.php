<?php
namespace App\Services;

use App\Models\CompaniesModel;
use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;

class CompaniesService
{
    public static $company;


    public static function getCompanies()
    {
        return CompaniesModel::all();
    }

    public static function getCompany($id)
    {
        return CompaniesModel::find($id);
    }

    public static function getUsersByCompany($id)
    {
        return CompaniesModel::find($id)->users;
    }

    public static function createCompanies(array $items)
    {
        self::$company = CompaniesModel::create($items);
        return new static;
    }

    public static function updateCompany($id, array $data)
    {
        $company = CompaniesModel::find($id);
        $company->update($data);
        return $company;
    }

    public static function deleteCompany($id)
    {
        $company = CompaniesModel::find($id);
        $company->delete();
        return $company;
    }
    public static function get()
    {
        return self::$company;
    }

    public static function pluckService($id)
    {
        $ca= CompaniesModel::select('services')->where('id',$id)->get()->reduce(function ($accumulator, $item) {
        $data = $item->services;
        $opcionesDelItem = collect($data)->mapWithKeys(function ($value, $key) {
            return [$key => $key];
        })->toArray();

        return array_merge($accumulator, $opcionesDelItem);
        }, []);

        return array_intersect_key($ca, array_flip(ServiceRequestModel::TYPE_SERVICE));
    }

}

?>
