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
        Schema::create('companies', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->enum('type',[
                'cc',
                'ce',
                'nit',
                'pp',
                'ppt',
                'pep'
            ])->nullable()->comment('Tipo de identificación');
            $table->string('nit')->nullable()->comment('Identificación');
            $table->string('name')->comment('Razón social o nombre');
            $table->string('email')->nullable()->comment('Correo Corporativo');
            $table->string('phone')->nullable()->comment('Teléfono');
            $table->string('address')->nullable()->comment('Puesto de trabajo');
            $table->string('country')->nullable()->comment('Departamento');
            $table->string('city')->nullable()->comment('Ciudad');
            $table->string('billing_time')->nullable()->comment('Tiempo de facturación');
            $table->string('payment_days')->nullable()->comment('dias de pagos');
            $table->json('formats')->nullable()->comment('Documentos de formatos predeterminados');
            $table->json('services')->nullable()->comment('Servicios contratados');
            $table->json('type_of_test')->nullable()->comment('costo por tipo de prueba');
            $table->longText('contract')->nullable()->comment('Contrato del servicio');
            $table->tinyInteger('status')->default(1)->comment('Activo: 1, Inactivo: 0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
