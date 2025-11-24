<?php
// Script de prueba para verificar que el Storage encuentra el archivo

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Storage;

echo "Probando acceso al archivo movies.json...\n\n";

$path = 'data/movies.json';

echo "1. Verificando si el archivo existe: ";
if (Storage::exists($path)) {
    echo "✓ SÍ EXISTE\n";
} else {
    echo "✗ NO EXISTE\n";
}

echo "\n2. Intentando leer el contenido...\n";
try {
    $json = Storage::get($path);
    $movies = json_decode($json, true);
    echo "✓ Archivo leído correctamente\n";
    echo "✓ Número de películas: " . count($movies) . "\n";
    echo "\n3. Primera película:\n";
    echo json_encode($movies[0], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo "✗ Error al leer: " . $e->getMessage() . "\n";
}

echo "\n\n4. Ruta completa del storage: " . storage_path('app') . "\n";
echo "5. Archivo esperado en: " . storage_path('app/data/movies.json') . "\n";
echo "6. ¿El archivo existe en el sistema? " . (file_exists(storage_path('app/data/movies.json')) ? 'SÍ' : 'NO') . "\n";
