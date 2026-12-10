<?php
	session_start();
  $_SESSION['edad'] = 48;
	echo "Mi edad es de ".$_SESSION['edad']." años";
?>