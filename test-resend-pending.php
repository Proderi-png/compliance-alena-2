<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\MettingDocument\MettingDocument;
use Illuminate\Support\Facades\DB;

echo "=== PRUEBA DE RECORDATORIO A PENDIENTES ===\n\n";

// Obtener una acta con asistentes
$mettingDocument = MettingDocument::with('assistants')->first();

if (!$mettingDocument) {
    echo "❌ No hay actas en la base de datos\n";
    exit(1);
}

echo "📋 Acta: {$mettingDocument->name} (#{$mettingDocument->id})\n";
echo "   Código: {$mettingDocument->code}\n";
echo "   Status: {$mettingDocument->status_id}\n\n";

$allAssistants = $mettingDocument->assistants;
$totalAssistants = $allAssistants->count();

echo "👥 Total de asistentes: {$totalAssistants}\n\n";

// Clasificar asistentes
$signed = $allAssistants->filter(fn($a) => $a->pivot->approved === 1);
$rejected = $allAssistants->filter(fn($a) => $a->pivot->approved === 0);
$pending = $allAssistants->filter(fn($a) => is_null($a->pivot->approved) || $a->pivot->approved == 0);

echo "📊 Estado de firmas:\n";
echo "   ✅ Firmados: {$signed->count()}\n";
echo "   ❌ Rechazados: {$rejected->count()}\n";
echo "   ⏳ Pendientes: {$pending->count()}\n\n";

if ($signed->isNotEmpty()) {
    echo "✅ FIRMADOS:\n";
    foreach ($signed as $assistant) {
        echo "   - {$assistant->fullname} ({$assistant->email})\n";
        echo "     Fecha: {$assistant->pivot->approval_date}\n";
    }
    echo "\n";
}

if ($pending->isNotEmpty()) {
    echo "⏳ PENDIENTES (recibirán recordatorio):\n";
    foreach ($pending as $assistant) {
        $status = is_null($assistant->pivot->approved) ? 'Sin respuesta' : 'Rechazado';
        echo "   - {$assistant->fullname} ({$assistant->email}) [{$status}]\n";
    }
    echo "\n";
} else {
    echo "✨ ¡Todos los asistentes ya han firmado!\n\n";
}

echo "🔗 Para probar el botón, ve a:\n";
echo "   https://compliance-alena.test/metting-documents/{$mettingDocument->code}\n";
echo "   Y haz clic en el botón 'Recordar Pendientes'\n\n";

echo "📧 Los correos se enviarán SOLO a los {$pending->count()} asistentes pendientes.\n";
