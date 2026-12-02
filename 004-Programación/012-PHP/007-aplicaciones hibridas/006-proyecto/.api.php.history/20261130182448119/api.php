<?php
header("Content-Type: application/json");

$datos = json_decode(file_get_contents("php://input"), true);

echo json_encode([
    "estado" => "ok",
    "recibido" => $datos
]);

$archivo = fopen(date('U').".txt",'w'); // Abro un archivo para escribir
fwrite($archivo,json_encode($datos));
fclose($archivo);
?>