<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->timestamp('intensified_at')->nullable()->after('status')->comment('Fecha en que la solicitud pasó a Debida Diligencia Intensificada');
            $table->text('intensified_reason')->nullable()->after('intensified_at')->comment('Motivo (opcional) del paso a Debida Diligencia Intensificada');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn(['intensified_at', 'intensified_reason']);
        });
    }
};
