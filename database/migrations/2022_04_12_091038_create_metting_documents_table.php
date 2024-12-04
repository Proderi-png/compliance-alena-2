<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('metting_documents', function (Blueprint $table) {
            //$table->uuid('id')->primary();
            $table->id();
            $table->string('code');
            $table->string('name');
            $table->date('date')->nullable();
            $table->time('date_start')->nullable();
            $table->time('date_end')->nullable();
            $table->string('modality')->nullable();
            $table->longText('objective')->nullable();
            $table->longText('work_schedule')->nullable();
            $table->longText('performed_activities')->nullable();
            $table->longText('conclusions_and_commitments')->nullable();

            // Relación con la tabla companies
            $table->foreignUuid('company_id')->references('id')->on('companies')->onDelete('cascade');

            // Relación con la tabla users
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');

            // Relación con la tabla metting_document_status
            $table->foreignId('status_id')->references('id')->on('metting_document_statuses');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('metting_documents');
    }
};
