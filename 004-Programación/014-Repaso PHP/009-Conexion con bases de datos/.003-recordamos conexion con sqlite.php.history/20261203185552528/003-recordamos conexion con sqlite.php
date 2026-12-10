<?php
// Nos conectamos a la base de datos
$basededatos = new SQLite3('calendario.db');
// Le pedimos algo a la base de datos
$resultado = $basededatos->query("SELECT * FROM eventos");
// Devolvemos el resultado en pantalla
while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
    echo $fila['nombre']." - ".$fila['anio']." - ".$fila['mes']." - ".$fila['dia']."<br>";
}
// Y cerramos la conexión
$basededatos->close();

?>