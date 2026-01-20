// =========================
// 003.php - Analizador texto
// =========================


$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";


$texto = strtolower($texto);
$texto = preg_replace('/[^a-záéíóúüñ\s]/u', '', $texto);
$palabras = explode(' ', $texto);


$palabrasFiltradas = [];
foreach ($palabras as $palabra) {
if (mb_strlen($palabra) >= 3) {
$palabrasFiltradas[] = $palabra;
}
}


$conteo = array_count_values($palabrasFiltradas);


echo "Total de palabras: " . count($palabrasFiltradas) . "\n\n";


echo "Palabras repetidas:\n";
$maxRepeticiones = 0;
$palabraMasRepetida = "";


foreach ($conteo as $palabra => $veces) {
if ($veces > 1) {
echo "$palabra => $veces\n";
}
if ($veces > $maxRepeticiones) {
$maxRepeticiones = $veces;
$palabraMasRepetida = $palabra;
}
}


echo "\nPalabra más repetida: $palabraMasRepetida ({$maxRepeticiones} veces)\n";
?>