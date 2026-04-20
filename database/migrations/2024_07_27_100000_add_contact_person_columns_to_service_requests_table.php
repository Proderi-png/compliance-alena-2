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
            $table->string('contact_person_name')->nullable()->comment('Nombre de la persona de contacto');
            $table->string('contact_person_position')->nullable()->comment('Cargo de la persona de contacto');
            $table->string('contact_person_email')->nullable()->comment('Correo de la persona de contacto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropColumn(['contact_person_name', 'contact_person_position', 'contact_person_email']);
        });
    }
};
