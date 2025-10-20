<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MettingDocument\MettingDocument;
use App\Jobs\SendMettingDocumentSignatureEmail;
use Illuminate\Support\Facades\DB;

echo "=== PRUEBA DEL BOTÓN DE REENVÍO DE CORREOS ===\n\n";

// Obtener la primera acta
$mettingDocument = MettingDocument::with('assistants')->first();

if (!$mettingDocument) {
    echo "❌ No hay actas en la base de datos\n";
    exit(1);
}

echo "📋 Acta encontrada:\n";
echo "   ID: {$mettingDocument->id}\n";
echo "   Código: {$mettingDocument->code}\n";
echo "   Nombre: {$mettingDocument->name}\n";
echo "   Status ID: {$mettingDocument->status_id}\n";
echo "\n";

$assistants = $mettingDocument->assistants;

if ($assistants->isEmpty()) {
    echo "❌ Esta acta no tiene asistentes\n";
    exit(1);
}

echo "👥 Asistentes ({$assistants->count()}):\n";
foreach ($assistants as $assistant) {
    echo "   - {$assistant->fullname} ({$assistant->email})\n";
}
echo "\n";

// Simular el botón de envío
echo "📧 Enviando correos...\n";
$emailsSent = 0;

foreach ($assistants as $assistant) {
    if ($assistant->email) {
        echo "   ✓ Despachando correo para: {$assistant->fullname} ({$assistant->email})\n";
        SendMettingDocumentSignatureEmail::dispatch($mettingDocument, $assistant);
        $emailsSent++;
    } else {
        echo "   ⚠ Sin email: {$assistant->fullname}\n";
    }
}

echo "\n";
echo "✅ Total de correos despachados: {$emailsSent}\n";
echo "\n";

// Verificar trabajos en cola
$pendingJobs = DB::table('jobs')->count();
$failedJobs = DB::table('failed_jobs')->count();

echo "📊 Estado de la cola:\n";
echo "   Trabajos pendientes: {$pendingJobs}\n";
echo "   Trabajos fallidos: {$failedJobs}\n";
echo "\n";

if ($pendingJobs > 0) {
    echo "⏳ Los trabajos están en cola. Asegúrate de que el queue worker esté corriendo.\n";
    echo "   Ejecuta: php artisan queue:work\n";
} else {
    echo "✨ Los trabajos fueron procesados inmediatamente (o el queue worker los procesó muy rápido).\n";
}

echo "\n";
echo "🌐 Puedes revisar los correos en MailPit: http://localhost:8025\n";
