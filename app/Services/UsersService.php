<?php
namespace App\Services;

use App\Models\ProfileModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class UsersService
{

    public static $user;

    public static $id;

    public static function getUsers()
    {
        return User::Where('operador', 2 )->get();
    }

    public static function getClients()
    {
        return User::Where('operador', 1 )->get();
    }

    public static function getUser($id)
    {
        return User::find($id);
    }

    public static function getUserById($id)
    {
        return User::where('id', $id)->first();
    }

    public static function getUserByEmail($email)
    {
        return User::where('email', $email)->first();
    }

    public static function getClient($id)
    {
        return User::where('id', $id)->first();
    }

    public static function getClientByEmail($email)
    {
        return User::where('email', $email)->first();
    }

    public static function updateUser(User $user, array $data)
    {
        $user->update($data);
        return $user;
    }

    public static function updateprofile($id, array $data)
    {
        // $profile = ProfileModel::where('user_id',$id)->first();
        // $profile->update($data);
        $profile = ProfileModel::updateOrCreate(
            ['user_id' => $id],
            $data
        );
        return $profile;
    }

    public static function update($items)
    {

    }

    public static function disableUser(User $user)
    {
        $user->status = 0;
        $user->save();
        return $user;
    }



    public static function getUsersByCompanies(string $companyId)
    {
        return User::where('company_id', $companyId)->get();
    }

    public static function createUsers(array $items)
    {
        self::$user = User::create($items);
        self::$id = self::$user->id;
        return new static;
    }

    public static function getid()
    {
        return self::$id;
    }

    public static function createProfile($items)
    {
        $items['user_id'] = self::$id;
        ProfileModel::create($items);

        return new static;
    }

    public static function assignRoleTo($role)
    {
        if (self::$user) {
            self::$user->assignRole($role);
        }

        return new static; // Retorna la instancia actual para permitir encadenamiento
    }

    public static function get()
    {
        return self::$user;
    }
}

