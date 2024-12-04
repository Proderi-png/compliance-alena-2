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
        Schema::create('assistant_metting_document', function (Blueprint $table) {
            $table->id('id')->autoIncrement()->primary();
            $table->foreignId('assistant_id')->references('id')->on('assistants')->onDelete('cascade');
            $table->foreignId('metting_document_id')->references('id')->on('metting_documents')->onDelete('cascade');

            // Restricción clave unica para impedir entradas duplicadas, por ejemplo si existe una relacion de id 1 - 5, no puede existir otro con la misma relacion 1 - 5
            $table->unique(['assistant_id', 'metting_document_id'], 'assistant_id_metting_document_id_unique');

            $table->string('type');
            $table->tinyInteger('approved')->nullable()->comment('0 => rechazado, 1 => aprovado');
            $table->string('ip_address')->nullable();
            $table->string('browser')->nullable();
            $table->string('device')->nullable();
            $table->longText('comment')->nullable();

            $table->timestamp('approval_date')->nullable();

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
        Schema::dropIfExists('assistant_metting_document');
    }
};
