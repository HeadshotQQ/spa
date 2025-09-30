<?php
require_once __DIR__ . '/correoHelper.php';

echo "🔄 Iniciando verificación de recordatorios...\n";
echo "📅 Fecha actual: " . date('Y-m-d H:i:s') . "\n\n";

verificarRecordatoriosPendientes();

echo "✅ Verificación de recordatorios completada.\n";
echo "📧 Revisa los logs para ver si se enviaron correos.\n";
?>



