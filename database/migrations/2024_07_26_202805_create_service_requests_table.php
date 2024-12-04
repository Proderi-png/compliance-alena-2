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
        Schema::create('service_requests', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            // $table->unsignedBigInteger('user_operador_id')->comment('Operador que realizo la gestión');
            // $table->foreign('user_operador_id')->nullable()->references('id')->on('users')->onDelete('cascade');
            $table->foreignUuid('user_operador_id')->nullable()->references('id')->on('users')->onDelete('cascade');
            // $table->unsignedBigInteger('user_id')->comment('Cliente');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->unsignedBigInteger('provider_id')->comment('Proveedor');
            // $table->foreign('provider_id')->nullable()->references('id')->on('provider')->onDelete('cascade');
            $table->foreignUuid('provider_visit_id')->nullable()->references('id')->on('provider')->onDelete('cascade');
            $table->foreignUuid('provider_polygraphy_id')->nullable()->references('id')->on('provider')->onDelete('cascade');

            $table->string('code')->comment('Code unico');
            $table->string('type_service')->comment('Tipo de servicio');
            $table->string('name_of_the_evaluated')->nullable()->comment('Nombre del evaluado');
            $table->string('identification_number')->nullable()->comment('identificación del evaluado');
            $table->string('type_document')->nullable()->comment('tipo Documento');
            $table->string('person_type')->nullable()->comment('Tipo de Persona');
            $table->string('counterparty')->nullable()->comment('Contraparte');
            $table->string('workstation')->nullable()->comment('Cargo');
            $table->string('phone_1')->nullable()->comment('Telefono 1');
            $table->string('phone_2')->nullable()->comment('Telefono 2');
            $table->string('address')->nullable()->comment('Dirección');
            $table->string('city')->nullable()->comment('Ciudad');
            $table->longText('customer_comment')->nullable()->comment('Comnentario del cliente');
            $table->longText('operador_comment')->nullable()->comment('Comnentario del operador');
            $table->longText('supplier_comment')->nullable()->comment('Comnentario del proveedor');
            $table->longText('operador_to_supplier_comment')->nullable()->comment('Comnentario del operador al proveedor');
            $table->longText('operador_to_customer_comment')->nullable()->comment('Comnentario del operador al cliente');
            $table->json('formats')->nullable()->comment('Documentos de formatos');
            $table->enum('result',[
                'Favorable',
                'Desfavorable',
                'Sin Definir',
                'No reacción significativa de engaño',
                'Reacción significativa de engaño',
                'No opinion',
                'Para revisión'
                ])->nullable()->default('Sin Definir');
                // $table->string('result')->nullable()->comment('Resultado');
            $table->string('result_document')->nullable()->comment('Url del documento');
            $table->string('supplier_result_document')->nullable()->comment('Url del documento del proveedor');
            $table->enum('supplier_status',[
                'No se presento',
                'Pendiente',
                'Realizado',
                'Cancelada',
                null
            ])->nullable()->default(null)->comment('Estado de proveedor');
            $table->dateTime('date_of_polygraphy')->nullable()->comment('Fecha de poligrafia');
            $table->dateTime('date_of_polygraphy_finalized')->nullable()->comment('Fecha de poligrafia finalizada');
            $table->dateTime('date_of_visit')->nullable()->comment('Fecha de visita');
            $table->dateTime('date_of_visit_finalized')->nullable()->comment('Fecha de visita finalizada');
            $table->string('num_fact_supplier')->nullable()->comment('numero de factura o cuenta de cobro del proveedor');
            $table->string('num_fact')->nullable()->comment('numero de factura');
            $table->dateTime('date_modify_num_fact')->nullable()->comment('Fecha de modificación de factura');
            $table->string('num_siigo')->nullable()->comment('numero consecutivo de siigo');
            $table->dateTime('date_modify_num_siigo')->nullable()->comment('Fecha modificación de siigo');
            // $table->string('status_accounting')->nullable()->comment('estado ');
            $table->enum('status_accounting',[
                'Facturado',
                'Por facturar',
                ''
            ])->nullable()->default('')->comment('Estado de contabilidad');
            $table->enum('status_payment_supplier',[
                'Pendiente por pagar',
                'Contabilizado',
                'Pagado',
                ''
            ])->nullable()->default('')->comment('Estado de pago a proveedor');
            $table->enum('status',[
                'Pendiente',
                'En proceso',
                'Realizado',
                'Visita domiciliaria agendada',
                'Visita domiciliaria cancelada',
                'Visita domiciliaria reprogramada',
                'Poligrafia agendada',
                'Poligrafia realizada',
                'Poligrafia reprogramada',
                'Cancelada',
                'Cancelada por el cliente',
                'Vetting realizado',
                'No se presento',
                ])->nullable()->default('Pendiente')->comment('Estado');
            $table->dateTime('date_end_service')->nullable()->comment('Fecha finalizado del servicio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
