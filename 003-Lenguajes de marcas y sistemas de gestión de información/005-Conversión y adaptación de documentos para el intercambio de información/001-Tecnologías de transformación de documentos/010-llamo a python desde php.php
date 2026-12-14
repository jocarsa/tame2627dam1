<?php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);

  setlocale(LC_CTYPE, "C.UTF-8");

  if(isset($_FILES['pdf']['name'])){

    // Definimos las rutas
    $carpeta = __DIR__."/contenedor/";
    $ruta = $carpeta.basename($_FILES['pdf']['name']);
    $script = __DIR__."/011-separo pdf y zip.py";

    // Definimos el nombre del ZIP
    $zip = $ruta.".zip";

    // Creamos la carpeta si no existe
    if(!is_dir($carpeta)){
      mkdir($carpeta, 0775, true);
    }

    // Movemos el PDF a la carpeta
    if(move_uploaded_file($_FILES['pdf']['tmp_name'], $ruta)){

      // Ejecutamos Python
      $comando = "/usr/bin/python3 "
        .escapeshellarg($script)." "
        .escapeshellarg($ruta)." "
        .escapeshellarg($zip)." 2>&1";

      exec($comando, $salida, $codigo);

      // Si se ha creado correctamente el ZIP
      if($codigo == 0 && file_exists($zip)){

        // Enviamos el ZIP al navegador
        header("Content-Type: application/zip");
        header("Content-Disposition: attachment; filename=\"paginas.zip\"");
        header("Content-Length: ".filesize($zip));

        readfile($zip);

        // Eliminamos los archivos temporales
        unlink($ruta);
        unlink($zip);

        exit;

      }else{
        echo "<pre>";
        echo htmlspecialchars(implode("\n", $salida));
        echo "</pre>";
      }

    }else{
      echo "Error al subir el archivo";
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
      <label for="pdf">Sube aquí tu PDF</label>
      <input type="file" name="pdf" id="pdf" accept=".pdf" required>
      <input type="submit" value="Convertir y descargar">
    </form>

  </body>
</html>