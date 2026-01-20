// =========================
// 002.php - Carrito compras
// =========================


$carrito = [
["producto" => "Portátil", "precio" => 1200, "cantidad" => 1],
["producto" => "Ratón", "precio" => 25, "cantidad" => 2],
["producto" => "Teclado", "precio" => 45, "cantidad" => 1],
];


function calcularTotal(array $carrito): float {
$total = 0;
foreach ($carrito as $item) {
$total += $item['precio'] * $item['cantidad'];
}
return $total;
}


$total = calcularTotal($carrito);


echo "Carrito de compras:\n";
foreach ($carrito as $item) {
$subtotal = $item['precio'] * $item['cantidad'];
echo "Producto: {$item['producto']} | Precio: {$item['precio']}€ | Cantidad: {$item['cantidad']} | Subtotal: {$subtotal}€\n";
}


$descuento = 0;
if ($total > 1000) {
$descuento = 0.10;
} elseif ($total > 500) {
$descuento = 0.05;
}


$importeDescuento = $total * $descuento;
$totalFinal = $total - $importeDescuento;


echo "\nTotal sin descuento: {$total}€\n";
echo "Descuento aplicado: " . ($descuento * 100) . "% ({$importeDescuento}€)\n";
echo "Total final: {$totalFinal}€\n";