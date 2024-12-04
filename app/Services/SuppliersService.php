<?php
namespace App\Services;

use App\Models\ProviderModel;

class SuppliersService
{
    public static $provider;

    public static function getProviders()
    {
        return ProviderModel::all();
    }

    public static function getProvidersSelect()
    {
        return ProviderModel::select('id', 'name')->get();
    }

    public static function findByService($name)
    {
        return ProviderModel::whereJsonContains('services', $name)->get();
    }

    public static function findByServiceSelect($name)
    {
        return ProviderModel::select('id', 'name')->whereJsonContains('services', $name)->get();
    }


    public static function getProvider($id)
    {
        return ProviderModel::find($id);
    }

    public static function createProvider(array $items)
    {
        self::$provider = ProviderModel::create($items);
        return new static;
    }

    public static function updateProvider($id, array $data)
    {
        $provider = ProviderModel::find($id);
        $provider->update($data);
        return $provider;
    }

    public static function get()
    {
        return self::$provider;
    }
}

?>
