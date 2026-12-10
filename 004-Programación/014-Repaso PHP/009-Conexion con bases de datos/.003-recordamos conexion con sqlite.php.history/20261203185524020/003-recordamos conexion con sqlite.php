<?php

$basededatos = new SQLite3('calendario.db');

$resultado = $basededatos->query("SELECT * FROM eventos");

while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
    echo $fila['nombre']." - ".$fila['anio']." - ".$fila['mes']." - ".$fila['dia']."<br>";
}

$db->close();

?>