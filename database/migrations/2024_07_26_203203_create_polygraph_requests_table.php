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
        Schema::create('polygraph_requests', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            $table->string('type_of_test')->comment('Tipo de prueba');;
            // $table->unsignedBigInteger('service_request_id')->comment('Relación de servicio');
            // $table->foreign('service_request_id')->references('id')->on('service_requests')->onDelete('cascade');
            $table->foreignUuid('service_request_id')->references('id')->on('service_requests')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('polygraph_requests');
    }
};
