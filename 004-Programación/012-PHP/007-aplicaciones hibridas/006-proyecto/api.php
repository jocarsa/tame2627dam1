<?php
header("Content-Type: application/json");

$datos = json_decode(file_get_contents("php://input"), true);

// Abro un archivo para escribir
$archivo = fopen(date('U').".txt", 'w');

// Convierto el array de PHP a una cadena JSON
fwrite($archivo, json_encode($datos));

// Cierro el archivo
fclose($archivo);

// Envío la respuesta al cliente
echo json_encode([
    "estado" => "ok",
    "recibido" => $datos
]);
?>