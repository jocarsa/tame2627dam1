<?php

$basededatos = new SQLite3('calendario.db');

$resultado = $db->query("SELECT * FROM eventos");

while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
    echo $fila['nombre']." - ".$fila['apellidos']." - ".$fila['email']." - ".$fila['telefono']."<br>";
}

$db->close();

?>