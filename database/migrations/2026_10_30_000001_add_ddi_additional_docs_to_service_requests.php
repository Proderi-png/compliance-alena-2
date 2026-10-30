<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->text('ddi_requested_docs')->nullable()->after('intensified_reason')->comment('Documentos adicionales que el operador solicita al cliente en DDI');
            $table->timestamp('ddi_docs_uploaded_at')->nullable()->after('ddi_requested_docs')->comment('Fecha en que el cliente adjuntó los documentos adicionales de DDI');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn(['ddi_requested_docs', 'ddi_docs_uploaded_at']);
        });
    }
};
