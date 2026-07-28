<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_counterparties', function (Blueprint $table) {
            $table->string('counterparty')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_counterparties', function (Blueprint $table) {
            $table->enum('counterparty', [
                'Cliente',
                'Cliente DDI',
                'Proveedor',
                'Proveedor Financiero',
                'Empleado',
                'Accionista',
                'Contratista',
                'beneficiario',
                'Saneamiento',
                'prepago de obligacion',
                'Proveedor no Recurrente',
                'Aliado Comercial',
                'Asesor Externo',
                'Otros',
            ])->change();
        });
    }
};
