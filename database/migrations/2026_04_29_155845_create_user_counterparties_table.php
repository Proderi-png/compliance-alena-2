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
        Schema::create('user_counterparties', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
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
                'Otros'
            ]);
            $table->timestamps();

            $table->unique(['user_id', 'counterparty']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_counterparties');
    }
};
