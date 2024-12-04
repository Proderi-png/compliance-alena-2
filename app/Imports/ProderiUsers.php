<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

use Illuminate\Support\Facades\DB;
use App\Models\CompaniesModel;
use App\Models\ProfileModel;
use App\Models\User;

class ProderiUsers implements ToCollection,WithHeadingRow, WithMultipleSheets
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        DB::beginTransaction();
        foreach ($collection as $row) {

            $companies = CompaniesModel::firstOrCreate([
                'name' => $row['companies']
            ],
            [
                'name'              =>$row['companies'],
                'nit'               =>$row['nit'],
                'phone'             =>$row['phone'],
                'email'             =>$row['email2'],
                'created_at'        =>$row['created'],
                'updated_at'        =>$row['updated'],
            ]);

            $user = User::create([
                'company_id'        => $companies->id,
                'name'              => $row['name'],
                'lastname'          => $row['lastname'],
                'email'             => $row['email'],
                'password'          => $row['password'],
                'remember_token'    => $row['remember_token'],
                'operador'          => 1,
                'created_at'        => $row['created_at'],
                'updated_at'        => $row['updated_at'],
            ])->assignRole('Standard');

            $profile = ProfileModel::create([
                'user_id' => $user->id,
                'workstation' => strtoupper($row['workstation']),
                'departament' => strtoupper($row['departament']),
                'mobile' => $row['mobile'],
            ]);
        }
        DB::commit();
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }
}
