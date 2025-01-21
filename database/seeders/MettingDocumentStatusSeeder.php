<?php

namespace Database\Seeders\MettingDocument;

use App\Models\MettingDocument\MettingDocumentStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MettingDocumentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MettingDocumentStatus::create([
            'name' => 'Ningún asistente a firmado aún',
        ]);

        MettingDocumentStatus::create([
            'name' => 'Faltan algunos asistentes por firmar',
        ]);

        MettingDocumentStatus::create([
            'name' => 'Todos los asistentes han firmado, se legalizó la acta.',
        ]);
    }
}