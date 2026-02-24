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
        Schema::table('service_requests', function (Blueprint $table) {
            $table->enum('is_pep', ['Sí', 'No'])->nullable()->default(null)->after('result')->comment('¿Es la contraparte PEP? (Persona Expuesta Políticamente)');
            $table->longText('concept_document')->nullable()->after('is_pep')->comment('Documento del concepto emitido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn('is_pep');
            $table->dropColumn('concept_document');
        });
    }
};
