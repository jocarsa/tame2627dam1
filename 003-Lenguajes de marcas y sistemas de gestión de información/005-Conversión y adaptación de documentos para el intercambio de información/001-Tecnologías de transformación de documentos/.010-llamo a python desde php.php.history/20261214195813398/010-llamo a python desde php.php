<?php
  // Si me estás enviando un archivo
  if(isset($_FILES['pdf']['name'])){
    // Movemos el archivo a la carpeta
    move_uploaded_file(
      $_FILES['pdf']['tmp_name'],
      "contenedor/".$_FILES['pdf']['name']
    );
    exec("python3 011-separo pdf y zip.py"")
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