<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  if(isset($_FILES['pdf']['name'])){

    // Definimos las rutas absolutas
    $carpeta = __DIR__."/contenedor/";
    $ruta = $carpeta.basename($_FILES['pdf']['name']);
    $script = __DIR__."/011-separo pdf y zip.py";

    // Creamos la carpeta si no existe
    if(!is_dir($carpeta)){
      mkdir($carpeta, 0775, true);
    }

    // Movemos el archivo
    if(move_uploaded_file($_FILES['pdf']['tmp_name'], $ruta)){

      // Construimos el comando
      $comando = "/usr/bin/python3 "
        .escapeshellarg($script)." "
        .escapeshellarg($ruta)." 2>&1";

      // Ejecutamos Python
      exec($comando, $salida, $codigo);

      // Mostramos información de depuración
      echo "<pre>";
      echo htmlspecialchars($comando)."\n\n";
      echo htmlspecialchars(implode("\n", $salida));
      echo "\nCódigo de salida: ".$codigo;
      echo "</pre>";

    }else{
      echo "Error al mover el archivo";
    }
  }
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8">
  </head>
  <body>
    <h1>Sube un PDF y te lo parto en muchos PDF</h1>
    <form action="?" method="POST" enctype="multipart/form-data">
      <label for="pdf">Sube aquí tu pdf</label>
      <input type="file" name="pdf" id="pdf" accept=".pdf">
      <input type="submit">
    </form>
  </body>
</html>