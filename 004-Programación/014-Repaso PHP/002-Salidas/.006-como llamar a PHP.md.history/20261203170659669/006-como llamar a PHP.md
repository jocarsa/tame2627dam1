Los archivos PHP no se pueden abrir directamente en el navegador como los archivos HTML

La forma correcta de invocar a un archivo PHP es usando la URL del navegador

Si la carpeta está en (ejemplo):

/var/www/html/proyecto1/hola.php

Incorrecto:
file:///var/www/html/proyecto1/hola.php - Esto no va a funcionar
Correcto:
http://localhost/proyecto1/hola.php - Esto sí que va a funcionar

Correspondencia mental

Lo que en Linux pongáis en 
/var/www/html/X
En la url se llama con 
http://localhost/X

Lo que en Windows/XAMPP pongáis en
C:\xampp\htdocs\X
En la url se llama con:
http://localhost/X

Porque digamos que /var/www/html equivale a http://localhost