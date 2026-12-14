<?php
  // Si me estás enviando un archivo
  if(isset($_FILES['pdf']['name'])){

    // Definimos la ruta del archivo
    $ruta = "contenedor/".basename($_FILES['pdf']['name']);

    // Movemos el archivo a la carpeta
    if(move_uploaded_file($_FILES['pdf']['tmp_name'], $ruta)){

      // Ejecutamos Python enviando la ruta del PDF
      exec(
        "python3 '011-separo pdf y zip.py' ".escapeshellarg($ruta)
      );

    }
  }
?>
<!doctype html>
<html>
  <head>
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