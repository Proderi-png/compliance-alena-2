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
        Schema::create('provider', function (Blueprint $table) {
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
            $table->string('identification_number')->nullable()->comment('numero de identificación del proveedor');
            $table->string('name')->comment('Nombre completo del proveedor');
            $table->string('email')->unique()->comment('Correo electronico del proveedor');
            $table->string('phone')->nullable()->comment('telefono');
            $table->string('country')->nullable()->comment('Departamento');
            $table->string('city')->nullable()->comment('telefono');
            $table->json('services')->nullable()->comment('Tipo de servicio con costo');
            $table->json('type_of_test')->nullable()->comment('costo por tipo de prueba');
            $table->enum('arl',[
                'SI',
                "NO",
                "No Aplica"
            ])->nullable()->comment('ARL');
            // $table->decimal('price_polygraphy', 13, 0)->nullable()->comment('Precio de poligrafia');
            // $table->decimal('price_visit', 13, 0)->nullable()->comment('Precio de visita');
            $table->string('billing_time')->nullable()->comment('Tiempo de facturación');
            $table->string('payment_days')->nullable()->comment('dias de pagos');
            $table->enum('type_of_invoice',['Factura','Cuenta de cobro'])->nullable()->comment('Tipo de factura');
            $table->longText('contract')->nullable()->comment('Contrato');
            $table->tinyInteger('status')->default(1)->comment('Activo: 1, Inactivo: 0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider');
    }
};
