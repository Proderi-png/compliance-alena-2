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
        Schema::create('service_read_documents', function (Blueprint $table) {
            // $table->id();
            $table->uuid('id')->primary();
            // $table->unsignedBigInteger('service_request_id');
            // $table->foreign('service_request_id')->references('id')->on('service_requests')->onDelete('cascade');
            $table->foreignUuid('service_request_id')->references('id')->on('service_requests')->onDelete('cascade');
            $table->string('ip_address');
            $table->string('browser');
            $table->string('device');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_read_documents');
    }
};
