<?php
	// Si me estás enviando un archivo
	if(isset($_FILE['pdf']['name'])){
  	// Movemos el archivo a la carpeta
  	move_uploaded_file(
    	$_FILE['pdf']['tmp_name'],
      "contenedor/".$_FILE['pdf']['name']
      );
  }
?>
<!doctype html>
<html>
	<head>
  </head>
  <body>
  	<form action="?" method="POST" enctype="multipart/form-data">
    	<label for="pdf">Sube aquí tu pdf</label>
    	<input type="file" name="pdf" id="pdf">
      <input type="submit">
    </form>
  </body>
</html>