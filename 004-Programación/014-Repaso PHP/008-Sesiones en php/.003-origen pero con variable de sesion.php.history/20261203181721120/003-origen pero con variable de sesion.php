<?php
	session_start();
  $_SESSION['edad'] = 48;
	echo "Mi edad es de ".$_SESSION['edad']." años";
?>
<a href="004-destino.php">Vamos a la segunda pagina</a>