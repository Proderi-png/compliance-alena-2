<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MettingDocument\MettingDocument;
use App\Jobs\SendMettingDocumentSignatureEmail;
use Illuminate\Support\Facades\DB;

echo "=== PRUEBA DE ENVÍO DE CORREOS ===\n\n";

// Obtener la primera acta
$mettingDocument = MettingDocument::with('assistants')->first();

if (!$mettingDocument) {
    echo "❌ No hay actas en la base de datos\n";
    exit(1);
}

echo "📋 Acta: {$mettingDocument->name}\n";
echo "   Código: {$mettingDocument->code}\n\n";

// Filtrar solo asistentes pendientes
$pendingAssistants = $mettingDocument->assistants->filter(function ($assistant) {
    return is_null($assistant->pivot->approved) || $assistant->pivot->approved == 0;
});

echo "⏳ Asistentes pendientes: {$pendingAssistants->count()}\n\n";

$emailsSent = 0;

// Enviar correos
foreach ($pendingAssistants as $assistant) {
    if ($assistant->email) {
        echo "📧 Despachando correo para: {$assistant->fullname} ({$assistant->email})\n";
        SendMettingDocumentSignatureEmail::dispatch($mettingDocument, $assistant);
        $emailsSent++;

        // Pequeña pausa para no sobrecargar
        usleep(100000); // 0.1 segundos
    }
}

echo "\n✅ Total de correos despachados: {$emailsSent}\n\n";

// Esperar un momento para que se procesen
echo "⏳ Esperando 3 segundos para que se procesen...\n";
sleep(3);

// Verificar estado de la cola
$pendingJobs = DB::table('jobs')->count();
$failedJobs = DB::table('failed_jobs')->count();

echo "\n📊 Estado de la cola:\n";
echo "   ⏳ Trabajos pendientes: {$pendingJobs}\n";
echo "   ❌ Trabajos fallidos: {$failedJobs}\n\n";

if ($failedJobs > 0) {
    echo "⚠️ HAY TRABAJOS FALLIDOS. Ejecuta:\n";
    echo "   php artisan tinker --execute=\"echo DB::table('failed_jobs')->orderBy('failed_at', 'desc')->first()->exception;\"\n\n";
} else {
    echo "✅ No hay trabajos fallidos\n\n";
}

if ($pendingJobs > 0) {
    echo "⏳ Hay {$pendingJobs} trabajo(s) en cola. El queue worker los procesará.\n\n";
} else {
    echo "✨ Todos los trabajos fueron procesados\n\n";
}

echo "🌐 Verifica los correos en MailPit: http://localhost:8025\n";
