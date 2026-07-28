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
        Schema::create('metting_document_evidences', function (Blueprint $table) {
            $table->id();

            // Relación con la tabla metting_documents
            $table->foreignId('metting_document_id')->constrained('metting_documents')->onDelete('cascade');

            $table->string('disk')->default('s3');
            $table->string('path');
            $table->string('original_name')->nullable();

            // Relación con la tabla users
            $table->foreignUuid('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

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
        Schema::dropIfExists('metting_document_evidences');
    }
};
