<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== PRUEBA DE LOGO EN CORREOS ===\n\n";

// Verificar que el logo existe
$logoPath = public_path('img/Logo Alena - 1.svg');
if (!file_exists($logoPath)) {
    echo "❌ ERROR: El logo no existe en la ruta:\n";
    echo "   $logoPath\n\n";
    echo "Por favor, verifica que el archivo 'Logo Alena - 1.svg' esté en la carpeta public/img/\n";
    exit;
}

echo "✅ Logo encontrado: " . basename($logoPath) . "\n";
echo "📁 Ruta: $logoPath\n";
echo "📊 Tamaño: " . number_format(filesize($logoPath) / 1024, 2) . " KB\n\n";

// Obtener un acta de prueba
$mettingDocument = \App\Models\MettingDocument\MettingDocument::where('code', 'AR68f67d2a1551a')
    ->with(['assistants', 'company'])
    ->first();

if (!$mettingDocument) {
    echo "❌ No se encontró el acta de prueba\n";
    exit;
}

// Obtener el primer asistente
$assistant = $mettingDocument->assistants->first();

if (!$assistant) {
    echo "❌ No hay asistentes en el acta\n";
    exit;
}

echo "📋 Acta: {$mettingDocument->name}\n";
echo "👤 Asistente de prueba: {$assistant->fullname}\n";
echo "📧 Email: {$assistant->email}\n\n";

// Generar URLs de prueba
$token = encrypt([
    'metting_document_id' => $mettingDocument->id,
    'assistant_id' => $assistant->id,
    'expires_at' => now()->addDays(7)
]);

$acceptUrl = route('metting-documents.signature.process', ['token' => $token . '?action=accept']);
$rejectUrl = route('metting-documents.signature.process', ['token' => $token . '?action=reject']);

echo "📤 Enviando correo de prueba...\n\n";

try {
    // Enviar el correo
    \Mail::to($assistant->email)->send(
        new \App\Mail\MettingDocument\MettingDocumentSignatureRequest(
            $mettingDocument,
            $assistant,
            $acceptUrl,
            $rejectUrl
        )
    );

    echo "✅ Correo enviado exitosamente!\n\n";
    echo "🎨 El correo ahora incluye:\n";
    echo "   ✓ Logo de Compliance Alena en el encabezado\n";
    echo "   ✓ Ruta del logo: {{ asset('img/Logo Alena - 1.svg') }}\n";
    echo "   ✓ Ancho: 200px\n";
    echo "   ✓ Responsive y centrado\n\n";
    echo "📬 Revisa MailPit en: http://localhost:8025\n";
    echo "   Para verificar que el logo se muestre correctamente\n";

} catch (\Exception $e) {
    echo "❌ Error al enviar el correo:\n";
    echo "   " . $e->getMessage() . "\n";
}
