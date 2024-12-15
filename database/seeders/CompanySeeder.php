<?php

namespace Database\Seeders;

use App\Models\CompaniesModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run($id = null): void
    {
        if ($id == null) {
            $id = Str::uuid();
        }

        // Primer registro con el id pasado o generado
        CompaniesModel::create([
            'id'        => $id,
            'type'      => 'nit',
            'name'      => 'PRODERI SAS',
            'nit'       => '900508403',
            'email'     => 'info@proderi.com',
            'phone'     => '3006049029',
            'address'   => 'Cra 38 #63b-85 local 4',
            'city'      => 'Barranquilla',
            'country'   => 'Atlantico'
        ]);

        // A partir de aquí, todos con Str::uuid()
        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Morarci Group',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Solfinanzas',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Autotropical',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Bancaplus',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Siigo',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Plastipack',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Litoplas',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Fintra',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Pet del caribe',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Central de hierros',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Foca',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Viva tu credito',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Fortia Logistics',
            'nit'     => '123',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Empresa de prueba',
            'nit'     => '100200300',
            'email'   => 'it@proderi.com',
            'phone'   => '3016347734',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        // Saltamos PRODERI SAS duplicado (era el #15)

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'AB MARINE GROUP SAS',
            'nit'     => '901167792',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'NATIONAL CONTROL SECURITY LTDA',
            'nit'     => '900100812',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Canguro International',
            'nit'     => '802011128',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ZERTEZAS SAS',
            'nit'     => '901052860-9',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'PAYNEXT',
            'nit'     => '901112884',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'EMTEMPOLY GROUP SAS',
            'nit'     => '900964340',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SERO SERVICIOS OCASIONALES',
            'nit'     => '860074408',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        // Eliminamos la repetición de SERO SERVICIOS OCASIONALES (#27)

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Asesores en Riesgos Empresariales & Seguridad A.R.E.S',
            'nit'     => '900708901-6',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'GELCO S.A.S',
            'nit'     => '890101692',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SECOFA S.A.S',
            'nit'     => '901103624-7',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CARNAZAS COLOMBIANA',
            'nit'     => '860517522',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SABBAG RADIOLOGOS',
            'nit'     => '802000333',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'INDUSTRIA ARTICUEROS SA',
            'nit'     => '890115917',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CONSULTORIA&SERVICIOS DC SAS',
            'nit'     => '900505181-8',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'RED NACIONAL DE VERACIDAD',
            'nit'     => '11185639',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ACERTAR POLIGRAFO VSA SAS',
            'nit'     => '900034210',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SELECCION TOTAL POLIGRAFO LTDA',
            'nit'     => '900003235-7',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'OP CONSULTORIAS Y POLIGRAFIAS S.A.S',
            'nit'     => '901028168-9',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ZENTOSA',
            'nit'     => '901238715',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        // Eliminamos la segunda ZENTOSA (#40)

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'GRUPO EMPRESARIAL SISEC SAS',
            'nit'     => '901123316',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'MATT POLYGRAPHY & CONSULTING SAS',
            'nit'     => '9013680349',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CHAPMAN WILCHES SAS',
            'nit'     => '802022539',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CIUDAD SALUD COLOMBIA SAS',
            'nit'     => '830114141',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'COLOMBIA OUTSOURCING Y ASESORIAS',
            'nit'     => '900886101',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Vishnu Security ltda',
            'nit'     => '901403604 - 7',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'DIAGNOSTICENTRO MONTAJES METALMECANICOS Y SERVICIOS SUPERCOCHES',
            'nit'     => '900434809',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'AIPoligrafia',
            'nit'     => '79051294',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CONFIANZA INTEGRAL',
            'nit'     => '9011709720',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'RM&SS CONSULTORES LTDA',
            'nit'     => '900081208-6',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        // Eliminamos segundo RM&SS CONSULTORES LTDA (#51)

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Montzu Poligrafia',
            'nit'     => '900522546-4',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CB CONSULTORES',
            'nit'     => '9008536851',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'PROMIGAS S.A',
            'nit'     => '890105526',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'COLPRYST ASESORES LTDA',
            'nit'     => '800105845-0',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SELECTION SOLUTIONS',
            'nit'     => '830141131-2',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'aliados y soluciones estrategicas sas',
            'nit'     => '900900306',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'MEICO S.A',
            'nit'     => '890101176',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Total Security Services LTDA',
            'nit'     => '830510430',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CONTRATACIONES SEGURAS',
            'nit'     => '901075623-9',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'HANNCLEM PHARMA',
            'nit'     => '9008947371',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'MEICO',
            'nit'     => '8901011760',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'H & Y UNCOVER',
            'nit'     => '900962802',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Nutrahan SAS',
            'nit'     => '901703048',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Hannclem Global SAS',
            'nit'     => '901396329',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'BSE SAS',
            'nit'     => '901673691',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Servicios Integrales Competitivos De La Costa SAS',
            'nit'     => '900465516',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SELECTIVOS PLUS SAS',
            'nit'     => '901479399',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SISOC Y SECURITY SAS',
            'nit'     => '9011992443',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'FUNDACION HOSPITAL UNIVERSIDAD DEL NORTE',
            'nit'     => '8901128013',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'LABORATORIOS CONTINENTAL',
            'nit'     => '8001326742',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'VICPIMAR SAS',
            'nit'     => '8060011472',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'INVERSIONES CCL SAS',
            'nit'     => '9004942136',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'GRANABASTOS',
            'nit'     => '890115085',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'EDUBAR',
            'nit'     => '800091140',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CSB',
            'nit'     => '0000000000',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ASOCIACIÓN COLOMBIANA DE OFICIANES DE CUMPLIMIENTO',
            'nit'     => '901319106',
            'email'   => 'info@cumplimientocaribe.org',
            'phone'   => '3016347734',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ALVARO VENEGAS Y CIA S EN C',
            'nit'     => '800138563',
            'email'   => 'example@example.com',
            'phone'   => '123',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'TALENTO HUMANO VITAL SAS',
            'nit'     => '900849042',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Distribuidora Ancla SAS',
            'nit'     => '806001906',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Agregados e inversiones casablanca sas',
            'nit'     => '901306525',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'OP CONSULTORIAS Y POLIGRAFIAS SAS',
            'nit'     => '901028168',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CESSABIT SAS',
            'nit'     => '9017808318',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'TECNICAL SECURITY SAS',
            'nit'     => '901022402',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Master Security Consulting',
            'nit'     => '9010679032',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SURTIGAS',
            'nit'     => '890400869',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Vetiser SAS',
            'nit'     => '901705056',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ESF GESTIÓN HUMANA Y CALIDAD',
            'nit'     => '22785925',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SISOC & SECURITY SAS',
            'nit'     => '901199244',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'UNIPACK COLOMBIA SAS',
            'nit'     => '900584429-6',
            'email'   => 'jefegestionhumana@unipack.com.co',
            'phone'   => '6053798383',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Gestión Ambiental y Sanitaria SAS',
            'nit'     => '800247874',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'ANDISEG LTDA',
            'nit'     => '860032347',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CI FORTIA MINERALS S.A.S',
            'nit'     => '800023551',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'GEOEXPLOTACIONES S.A.S',
            'nit'     => '807001461',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'FORTIA RESOURCES S.A.S',
            'nit'     => '32003673',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Consultoría seguridad integral SAS',
            'nit'     => '900339342',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Distribuidora Ancla',
            'nit'     => '0000000000',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SPE POLIGRAFIA',
            'nit'     => '901565248',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SECURITY TECHNOLOGY DE COLOMBIA SAS',
            'nit'     => '9001746713',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'KREDIT PLUS S.A.',
            'nit'     => '900387878',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Dexifrar',
            'nit'     => '901175526',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SERVICIOS ESPECIALIZADOS GENERALES DE LA COSTA SAS',
            'nit'     => '901638970',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'GRUPO FI DE COLOMBIA SAS',
            'nit'     => '901577676',
            'email'   => 'carlos.caicedo@finvivir.com.co',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'proderi',
            'nit'     => '12345678',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'safety2011sas.com',
            'nit'     => '900436389',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'XXXXXXXXXXX',
            'nit'     => '1232456789',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'SOLPOR ASESORIAS S.A.S',
            'nit'     => '901483611',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'REVAL',
            'nit'     => '830097673',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'CPI SOLUTIONS',
            'nit'     => '900840378',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'FINSOCIAL S.A',
            'nit'     => '9005165746',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'POLIREC ZONA FRANCA S.A.S.',
            'nit'     => '901215123 - 1',
            'email'   => 'example@example.com',
            'phone'   => '12345',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'INGENIERIA Y SOLUCIONES ESPECIALIZADAS S.A.S. (ISES S.A.S.)',
            'nit'     => '900413588-6',
            'email'   => 'example@example.com',
            'phone'   => '123',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);

        CompaniesModel::create([
            'id'      => Str::uuid(),
            'type'    => 'nit',
            'name'    => 'Carmen Bustos - Revisoria Fiscal',
            'nit'     => '39740484',
            'email'   => 'example@example.com',
            'phone'   => '123',
            'address' => '',
            'city'    => '',
            'country' => ''
        ]);
    }
}
