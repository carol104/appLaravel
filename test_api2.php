<?php
// Script de prueba simplificado

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$path = storage_path('app/data/movies.json');

echo "Probando acceso directo al archivo...\n\n";
echo "Ruta: $path\n";
echo "¿Existe? " . (file_exists($path) ? 'SÍ ✓' : 'NO ✗') . "\n\n";

if (file_exists($path)) {
    $json = file_get_contents($path);
    $movies = json_decode($json, true);
    echo "Películas encontradas: " . count($movies) . "\n";
    echo "Primera película: " . $movies[0]['title'] . " (" . $movies[0]['year'] . ")\n";
}
